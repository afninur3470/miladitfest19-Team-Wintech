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

            if (Schema::hasColumn('orders', 'courier_earning')) {
                $selectCols[] = 'orders.courier_earning';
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
                ->get();

            if ($hasCourierIdCol) {
                $activeDeliveries = (clone $baseQuery)
                    ->where('deliveries.courier_id', $userId)
                    ->where('orders.status', '!=', 'completed')
                    ->whereNotIn('orders.status', ['cancelled', 'rejected'])
                    ->where('deliveries.status', '!=', 'delivered')
                    ->select($selectCols)
                    ->orderByDesc('deliveries.id')
                    ->get();

                $completedDeliveries = (clone $baseQuery)
                    ->where('deliveries.courier_id', $userId)
                    ->where('orders.status', 'completed')
                    ->select($selectCols)
                    ->orderByDesc('deliveries.id')
                    ->get()
                    ->map(function ($item) {
                        $proofPath = $item->delivery_proof_photo ?? ($item->proof_photo ?? null);
                        $item->delivery_proof_url = $proofPath
                            ? (str_starts_with($proofPath, 'http') ? $proofPath : asset('storage/' . ltrim(preg_replace('#^/?storage/#', '', $proofPath), '/')))
                            : null;
                        return $item;
                    });
            }
        }

        $totalEarnings = $completedDeliveries->sum(function ($d) {
            return (int) ($d->courier_earning ?? 2000);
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

        // Validasi urutan agar tombol tidak bisa diklik melompat atau diklik ulang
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
                if (Schema::hasColumn('deliveries', 'delivery_proof_photo')) {
                    $deliveryUpdate['delivery_proof_photo'] = $proofPath;
                }
                if (Schema::hasColumn('deliveries', 'proof_photo')) {
                    $deliveryUpdate['proof_photo'] = $proofPath;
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

                if ($proofPath && Schema::hasColumn('orders', 'delivery_proof_photo')) {
                    $orderUpdate['delivery_proof_photo'] = $proofPath;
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