<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class KurirController extends Controller
{
    private function isCourierSuspended(int $userId): bool
    {
        if (!Schema::hasTable('users') || !Schema::hasColumn('users', 'status')) {
            return false;
        }

        $user = DB::table('users')->where('id', $userId)->first();
        return $user && strtolower((string) ($user->status ?? '')) === 'suspended';
    }

    private function buildProofUrl(?string $rawPath): ?string
    {
        if (!$rawPath) {
            return null;
        }

        if (str_starts_with($rawPath, 'http://') || str_starts_with($rawPath, 'https://')) {
            return $rawPath;
        }

        $clean = ltrim(preg_replace('#^/?storage/#', '', $rawPath), '/');
        return route('media.public', ['path' => $clean]);
    }

    private function resolveCourierEarning(object $item): int
    {
        $candidateKeys = [
            'courier_earning',
            'courier_fee',
            'delivery_fee',
            'shipping_fee',
            'shipping_cost',
            'ongkir',
            'order_courier_earning',
            'order_courier_fee',
            'order_delivery_fee',
            'order_shipping_fee',
            'order_shipping_cost',
            'order_ongkir',
        ];

        foreach ($candidateKeys as $key) {
            if (isset($item->{$key}) && is_numeric($item->{$key}) && (int) $item->{$key} > 0) {
                return (int) $item->{$key};
            }
        }

        // Tarif dasar ongkir Rp3.000 + kilat Rp2.000 bila pesanan kilat
        $baseOngkir = 3000;
        $expressBonus = !empty($item->is_express) ? 2000 : 0;

        return $baseOngkir + $expressBonus;
    }

    private function attachCourierRatingAndReview(object $item, int $courierId): object
    {
        $rating = null;
        $comment = '';

        // 1. Cek properti langsung jika sudah ada dari join/select
        foreach (['courier_rating', 'customer_rating', 'rating'] as $rCol) {
            if (isset($item->{$rCol}) && is_numeric($item->{$rCol}) && (int) $item->{$rCol} > 0) {
                $rating = min(5, max(1, (int) $item->{$rCol}));
                break;
            }
        }

        foreach (['courier_review_comment', 'courier_comment', 'review_comment', 'rating_comment', 'comment'] as $cCol) {
            if (!empty($item->{$cCol}) && is_string($item->{$cCol})) {
                $comment = trim($item->{$cCol});
                break;
            }
        }

        // 2. Cek tabel review terpisah jika tersedia
        $reviewTables = ['courier_reviews', 'delivery_reviews', 'order_reviews', 'store_reviews'];
        foreach ($reviewTables as $table) {
            if (!Schema::hasTable($table)) {
                continue;
            }

            $q = DB::table($table);
            $hasOrderId = Schema::hasColumn($table, 'order_id');
            $hasDeliveryId = Schema::hasColumn($table, 'delivery_id');
            $hasCourierId = Schema::hasColumn($table, 'courier_id');
            $hasTargetCol = Schema::hasColumn($table, 'target');
            $hasTargetTypeCol = Schema::hasColumn($table, 'target_type');
            $hasReviewableTypeCol = Schema::hasColumn($table, 'reviewable_type');
            $hasReviewableIdCol = Schema::hasColumn($table, 'reviewable_id');

            $q->where(function ($sub) use ($item, $courierId, $hasOrderId, $hasDeliveryId, $hasCourierId, $hasReviewableTypeCol, $hasReviewableIdCol) {
                $matched = false;
                if ($hasOrderId && !empty($item->order_id)) {
                    $sub->orWhere('order_id', $item->order_id);
                    $matched = true;
                }
                if ($hasDeliveryId && !empty($item->id)) {
                    $sub->orWhere('delivery_id', $item->id);
                    $matched = true;
                }
                if ($hasCourierId && !empty($courierId)) {
                    $sub->orWhere('courier_id', $courierId);
                    $matched = true;
                }
                if ($hasReviewableTypeCol && $hasReviewableIdCol && !empty($item->id)) {
                    $sub->orWhere(function ($m) use ($item) {
                        $m->whereIn('reviewable_type', ['courier', 'kurir', 'delivery', 'App\\Models\\Delivery'])
                            ->where('reviewable_id', $item->id);
                    });
                    $matched = true;
                }
                if (!$matched) {
                    $sub->whereRaw('1 = 0');
                }
            });

            if ($hasTargetCol) {
                $q->whereIn('target', ['courier', 'kurir']);
            } elseif ($hasTargetTypeCol) {
                $q->whereIn('target_type', ['courier', 'kurir']);
            }

            if ($hasCourierId && !$hasOrderId && !$hasDeliveryId) {
                $q->where('courier_id', $courierId);
            }

            $row = $q->orderByDesc('id')->first();
            if ($row) {
                foreach (['rating', 'courier_rating', 'stars'] as $rKey) {
                    if (isset($row->{$rKey}) && is_numeric($row->{$rKey}) && (int) $row->{$rKey} > 0) {
                        $rating = min(5, max(1, (int) $row->{$rKey}));
                        break;
                    }
                }
                foreach (['comment', 'review', 'note', 'notes', 'description'] as $cKey) {
                    if (!empty($row->{$cKey}) && is_string($row->{$cKey})) {
                        $comment = trim($row->{$cKey});
                        break;
                    }
                }
                break;
            }
        }

        $item->courier_rating = $rating;
        $item->courier_review_comment = $comment;

        return $item;
    }

    public function dashboard()
    {
        $userId = auth()->id();
        $isSuspended = $this->isCourierSuspended($userId);

        $verification = Schema::hasTable('courier_verifications')
            ? DB::table('courier_verifications')->where('user_id', $userId)->first()
            : null;

        $hasDeliveries = Schema::hasTable('deliveries');
        $hasOrders = Schema::hasTable('orders');
        $hasStores = Schema::hasTable('stores');
        $hasOrderItems = Schema::hasTable('order_items');
        $hasUsers = Schema::hasTable('users');

        $hasCourierIdCol = $hasDeliveries && Schema::hasColumn('deliveries', 'courier_id');

        $availableDeliveries = collect();
        $activeDeliveries = collect();
        $completedDeliveries = collect();

        if ($hasDeliveries && $hasOrders && $hasStores) {
            $baseQuery = DB::table('deliveries')
                ->join('orders', 'deliveries.order_id', '=', 'orders.id')
                ->join('stores', 'orders.store_id', '=', 'stores.id');

            if ($hasOrderItems) {
                $baseQuery->leftJoin('order_items', 'orders.id', '=', 'order_items.order_id');
            }

            if ($hasUsers && Schema::hasColumn('orders', 'customer_id')) {
                $baseQuery->leftJoin('users as customers', 'orders.customer_id', '=', 'customers.id');
            }

            $selectCols = [
                'deliveries.*',
                'orders.order_code',
                'orders.status as order_status',
                'orders.total_amount',
                'orders.payment_method',
                'orders.is_express',
                'orders.notes as order_notes',
                'stores.name as store_name',
                'stores.address as store_address',
            ];

            foreach (['courier_earning', 'courier_fee', 'delivery_fee', 'shipping_fee', 'shipping_cost', 'ongkir'] as $feeCol) {
                if (Schema::hasColumn('orders', $feeCol)) {
                    $selectCols[] = "orders.$feeCol as order_$feeCol";
                }
            }

            foreach (['courier_rating', 'rating', 'courier_comment', 'courier_review_comment', 'review_comment'] as $revCol) {
                if (Schema::hasColumn('orders', $revCol)) {
                    $selectCols[] = "orders.$revCol as order_$revCol";
                }
            }

            foreach (['delivery_proof_photo', 'proof_photo', 'proof_path', 'photo_path'] as $orderProofCol) {
                if (Schema::hasColumn('orders', $orderProofCol)) {
                    $selectCols[] = "orders.$orderProofCol as order_$orderProofCol";
                }
            }

            if (Schema::hasColumn('stores', 'latitude')) {
                $selectCols[] = 'stores.latitude as store_lat';
            }
            if (Schema::hasColumn('stores', 'longitude')) {
                $selectCols[] = 'stores.longitude as store_lng';
            }

            if ($hasOrderItems) {
                foreach (['original_filename', 'total_pages', 'copies', 'paper_size', 'color_mode', 'binding_type'] as $itemCol) {
                    if (Schema::hasColumn('order_items', $itemCol)) {
                        $selectCols[] = "order_items.$itemCol";
                    }
                }
            }

            if ($hasUsers && Schema::hasColumn('orders', 'customer_id')) {
                $selectCols[] = 'customers.name as customer_name';
                $selectCols[] = 'customers.phone as customer_phone';
            }

            $availQuery = (clone $baseQuery)
                ->where('deliveries.status', 'available')
                ->whereNotIn('orders.status', ['completed', 'cancelled', 'rejected']);

            if ($hasCourierIdCol) {
                $availQuery->whereNull('deliveries.courier_id');
            }

            $availableDeliveries = $availQuery
                ->select($selectCols)
                ->orderByDesc('orders.is_express')
                ->orderBy('deliveries.id')
                ->get()
                ->unique('id')
                ->values();

            if ($hasCourierIdCol) {
                $activeDeliveries = (clone $baseQuery)
                    ->where('deliveries.courier_id', $userId)
                    ->whereNotIn('orders.status', ['completed', 'cancelled', 'rejected'])
                    ->whereNotIn('deliveries.status', ['delivered', 'completed'])
                    ->select($selectCols)
                    ->orderByDesc('deliveries.id')
                    ->get()
                    ->unique('id')
                    ->values();

                $completedDeliveries = (clone $baseQuery)
                    ->where('deliveries.courier_id', $userId)
                    ->where(function ($q) {
                        $q->whereIn('orders.status', ['completed', 'delivered'])
                            ->orWhereIn('deliveries.status', ['delivered', 'completed']);
                    })
                    ->select($selectCols)
                    ->orderByDesc('deliveries.id')
                    ->get()
                    ->unique('id')
                    ->values()
                    ->map(function ($item) use ($userId) {
                        $proofPath = $item->delivery_proof_photo
                            ?? ($item->proof_photo
                            ?? ($item->proof_path
                            ?? ($item->photo_path
                            ?? ($item->order_delivery_proof_photo
                            ?? ($item->order_proof_photo
                            ?? ($item->order_proof_path
                            ?? ($item->order_photo_path ?? null)))))));

                        $item->delivery_proof_url = $this->buildProofUrl($proofPath);
                        $item->calculated_earning = $this->resolveCourierEarning($item);

                        if (empty($item->courier_rating) && !empty($item->order_courier_rating)) {
                            $item->courier_rating = $item->order_courier_rating;
                        } elseif (empty($item->courier_rating) && !empty($item->order_rating)) {
                            $item->courier_rating = $item->order_rating;
                        }

                        if (empty($item->courier_review_comment)) {
                            $item->courier_review_comment = $item->order_courier_review_comment
                                ?? ($item->order_courier_comment
                                ?? ($item->order_review_comment ?? ''));
                        }

                        return $this->attachCourierRatingAndReview($item, (int) $userId);
                    });
            }
        }

        $totalEarnings = $completedDeliveries->sum(function ($d) {
            return (int) ($d->calculated_earning ?? $this->resolveCourierEarning($d));
        });

        $stats = [
            'available_count' => $availableDeliveries->count(),
            'active_count' => $activeDeliveries->count(),
            'completed_count' => $completedDeliveries->count(),
            'total_earnings' => $totalEarnings,
        ];

        return view('dashboards.kurir', compact(
            'isSuspended',
            'verification',
            'stats',
            'availableDeliveries',
            'activeDeliveries',
            'completedDeliveries'
        ));
    }

    public function acceptDelivery(int $deliveryId)
    {
        $userId = auth()->id();

        if ($this->isCourierSuspended($userId)) {
            return back()->withErrors(['courier' => 'Akun kurir Anda sedang dibekukan oleh Admin dan tidak dapat mengambil tugas baru.']);
        }

        if (!Schema::hasTable('deliveries')) {
            return back()->withErrors(['courier' => 'Tabel pengantaran tidak tersedia.']);
        }

        $accepted = DB::transaction(function () use ($deliveryId, $userId) {
            $query = DB::table('deliveries')
                ->where('id', $deliveryId)
                ->where('status', 'available');

            if (Schema::hasColumn('deliveries', 'courier_id')) {
                $query->whereNull('courier_id');
            }

            $delivery = $query->lockForUpdate()->first();
            if (!$delivery) {
                return null;
            }

            $updateData = [
                'status' => 'accepted',
                'updated_at' => now(),
            ];

            if (Schema::hasColumn('deliveries', 'courier_id')) {
                $updateData['courier_id'] = $userId;
            }

            DB::table('deliveries')->where('id', $deliveryId)->update($updateData);

            if (Schema::hasTable('orders') && Schema::hasColumn('orders', 'status') && !empty($delivery->order_id)) {
                DB::table('orders')->where('id', $delivery->order_id)->update([
                    'status' => 'diproses',
                    'updated_at' => now(),
                ]);
            }

            return $delivery;
        });

        if (!$accepted) {
            return back()->withErrors(['courier' => 'Tugas pengiriman sudah diambil kurir lain atau tidak lagi tersedia.']);
        }

        return back()->with('success', 'Tugas diterima! Status pesanan berubah menjadi Diproses di Customer dan Toko.');
    }

    public function updateDeliveryStatus(Request $request, int $deliveryId)
    {
        $userId = auth()->id();

        if ($this->isCourierSuspended($userId)) {
            return back()->withErrors(['courier' => 'Akun kurir Anda sedang dibekukan oleh Admin.']);
        }

        $rules = [
            'status' => 'required|in:picked_up,sedang_diantar,delivered',
        ];

        if ($request->input('status') === 'delivered') {
            $rules['delivery_proof_photo'] = 'required|image|mimes:jpg,jpeg,png,webp|max:5120';
        }

        $data = $request->validate($rules, [
            'delivery_proof_photo.required' => 'Wajib menyertakan bukti foto pesanan sudah sampai saat menekan Sudah Diantar.',
            'delivery_proof_photo.image' => 'Bukti foto harus berupa file gambar (JPG, PNG, atau WEBP).',
        ]);

        if (!Schema::hasTable('deliveries')) {
            return back()->withErrors(['courier' => 'Tabel pengantaran tidak tersedia.']);
        }

        $query = DB::table('deliveries')->where('id', $deliveryId);
        if (Schema::hasColumn('deliveries', 'courier_id')) {
            $query->where('courier_id', $userId);
        }

        $delivery = $query->first();
        if (!$delivery) {
            return back()->withErrors(['courier' => 'Data pengiriman tidak ditemukan.']);
        }

        $currentStatus = strtolower((string) ($delivery->status ?? 'accepted'));
        $nextStatus = $data['status'];

        $validTransition = match ($nextStatus) {
            'picked_up' => in_array($currentStatus, ['accepted', 'assigned', 'pending'], true),
            'sedang_diantar' => in_array($currentStatus, ['picked_up', 'sudah_dijemput', 'sudah_dijemput_kurir'], true),
            'delivered' => in_array($currentStatus, ['sedang_diantar', 'on_the_way'], true),
            default => false,
        };

        if (!$validTransition) {
            return back()->withErrors(['courier' => 'Status tidak dapat diperbarui karena tahap sebelumnya belum diselesaikan atau tahap ini sudah selesai.']);
        }

        $proofPath = null;
        if ($nextStatus === 'delivered' && $request->hasFile('delivery_proof_photo')) {
            $proofPath = $request->file('delivery_proof_photo')->store('deliveries/proofs', 'public');
        }

        DB::transaction(function () use ($delivery, $nextStatus, $proofPath) {
            $deliveryUpdate = [
                'status' => $nextStatus,
                'updated_at' => now(),
            ];

            if ($nextStatus === 'picked_up' && Schema::hasColumn('deliveries', 'picked_up_at')) {
                $deliveryUpdate['picked_up_at'] = now();
            }

            if ($proofPath) {
                foreach (['delivery_proof_photo', 'proof_photo', 'proof_path', 'photo_path'] as $col) {
                    if (Schema::hasColumn('deliveries', $col)) {
                        $deliveryUpdate[$col] = $proofPath;
                    }
                }
            }

            if ($nextStatus === 'delivered' && Schema::hasColumn('deliveries', 'delivered_at')) {
                $deliveryUpdate['delivered_at'] = now();
            }

            DB::table('deliveries')->where('id', $delivery->id)->update($deliveryUpdate);

            if (Schema::hasTable('orders') && Schema::hasColumn('orders', 'status') && !empty($delivery->order_id)) {
                $orderStatus = match ($nextStatus) {
                    'picked_up' => 'sudah_dijemput_kurir',
                    'sedang_diantar' => 'sedang_diantar',
                    'delivered' => 'completed',
                };

                $orderUpdate = [
                    'status' => $orderStatus,
                    'updated_at' => now(),
                ];

                if ($proofPath) {
                    foreach (['delivery_proof_photo', 'proof_photo', 'proof_path', 'photo_path'] as $col) {
                        if (Schema::hasColumn('orders', $col)) {
                            $orderUpdate[$col] = $proofPath;
                        }
                    }
                }

                if ($nextStatus === 'delivered' && Schema::hasColumn('orders', 'completed_at')) {
                    $orderUpdate['completed_at'] = now();
                }

                DB::table('orders')->where('id', $delivery->order_id)->update($orderUpdate);
            }
        });

        $msg = match ($nextStatus) {
            'picked_up' => 'Status berubah menjadi Sudah Dijemput Kurir di Customer dan Toko.',
            'sedang_diantar' => 'Status berubah menjadi Sedang Diantar di Customer dan Toko.',
            'delivered' => 'Bukti foto tersimpan. Pesanan kini berstatus COMPLETED dan masuk ke Riwayat Selesai.',
        };

        return back()->with('success', $msg);
    }
}