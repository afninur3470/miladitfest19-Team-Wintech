<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CustomerController extends Controller
{
    private function applyVerifiedStoreFilter($query)
    {
        if (Schema::hasColumn('stores', 'is_verified')) {
            return $query->where('stores.is_verified', 1);
        }

        if (Schema::hasColumn('stores', 'verification_status')) {
            return $query->whereIn('stores.verification_status', ['verified', 'approved']);
        }

        if (Schema::hasColumn('stores', 'status')) {
            return $query->whereIn('stores.status', ['verified', 'approved']);
        }

        return $query;
    }

    private function ensureRejectMessagesTable(): bool
    {
        if (Schema::hasTable('order_reject_messages')) {
            return true;
        }

        try {
            Schema::create('order_reject_messages', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('order_id')->index();
                $table->unsignedBigInteger('sender_id');
                $table->string('sender_role', 20);
                $table->text('message');
                $table->timestamps();
            });
        } catch (\Throwable $e) {
            return Schema::hasTable('order_reject_messages');
        }

        return Schema::hasTable('order_reject_messages');
    }

    private function ensureUserReportsTable(): bool
    {
        if (Schema::hasTable('user_reports')) {
            return true;
        }

        try {
            Schema::create('user_reports', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('reporter_id');
                $table->unsignedBigInteger('reported_user_id');
                $table->string('reported_role', 20);
                $table->unsignedBigInteger('order_id')->nullable();
                $table->string('reason', 120);
                $table->text('description');
                $table->string('status', 25)->default('open');
                $table->string('admin_note')->nullable();
                $table->timestamps();
            });
        } catch (\Throwable $e) {
            return Schema::hasTable('user_reports');
        }

        return Schema::hasTable('user_reports');
    }

    private function ensureCourierReviewsTable(): bool
    {
        if (Schema::hasTable('courier_reviews')) {
            return true;
        }

        try {
            Schema::create('courier_reviews', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('order_id')->index();
                $table->unsignedBigInteger('delivery_id')->nullable()->index();
                $table->unsignedBigInteger('courier_id')->index();
                $table->unsignedBigInteger('customer_id')->index();
                $table->unsignedTinyInteger('rating');
                $table->text('comment')->nullable();
                $table->timestamps();
            });
        } catch (\Throwable $e) {
            return Schema::hasTable('courier_reviews');
        }

        return Schema::hasTable('courier_reviews');
    }

    private function calculateDistanceFromStoreToDropoff(object $store, ?float $destLat, ?float $destLng): ?float
    {
        if (!isset($store->latitude, $store->longitude) || !is_numeric($store->latitude) || !is_numeric($store->longitude)) {
            return null;
        }
        if ($destLat === null || $destLng === null) {
            return null;
        }

        $earthRadius = 6371.0;
        $dLat = deg2rad($destLat - (float) $store->latitude);
        $dLon = deg2rad($destLng - (float) $store->longitude);

        $a = sin($dLat / 2) * sin($dLat / 2)
            + cos(deg2rad((float) $store->latitude)) * cos(deg2rad($destLat))
            * sin($dLon / 2) * sin($dLon / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        return round($earthRadius * $c, 2);
    }

    private function resolveOngkirByStoreDistance(?float $distanceKm): int
    {
        if ($distanceKm === null || $distanceKm <= 0) {
            return 3000;
        }

        $tierKm = (int) ceil($distanceKm);
        return max(1, min(3, $tierKm)) * 3000;
    }

    private function cancelExpiredCodOrdersForCustomer(int $userId): void
    {
        if (!Schema::hasTable('orders')) {
            return;
        }

        // Batalkan otomatis pesanan COD jika lewat 5 menit belum dikonfirmasi
        $cutoff = Carbon::now()->subMinutes(5);
        DB::table('orders')
            ->where('customer_id', $userId)
            ->where('payment_method', 'cod')
            ->whereIn('status', ['pending', 'pending_payment', 'paid'])
            ->whereNotNull('created_at')
            ->where('created_at', '<=', $cutoff)
            ->update([
                'status' => 'cancelled',
                'updated_at' => now(),
            ]);
    }

    private function loadStoreBindings($store): array
    {
        $defaults = [
            'staple' => 1000,
            'softcover' => 5000,
            'spiral' => 7000,
            'hardcover' => 15000,
        ];

        if (!$store) {
            return $defaults;
        }

        if (Schema::hasTable('binding_pricings')) {
            $saved = DB::table('binding_pricings')
                ->where('store_id', $store->id)
                ->pluck('price', 'binding_type');

            foreach ($saved as $type => $price) {
                if (array_key_exists($type, $defaults)) {
                    $defaults[$type] = (int) $price;
                }
            }
        } elseif (Schema::hasColumn('stores', 'binding_prices') && !empty($store->binding_prices)) {
            $decoded = json_decode($store->binding_prices, true);
            if (is_array($decoded)) {
                $defaults = array_merge($defaults, array_map('intval', $decoded));
            }
        } elseif (session()->has('mitra_binding_prices_' . $store->id)) {
            $sessionData = session('mitra_binding_prices_' . $store->id);
            if (is_array($sessionData)) {
                $defaults = array_merge($defaults, array_map('intval', $sessionData));
            }
        }

        return $defaults;
    }

    private function normalizeQrisUrl(string $raw): string
    {
        $val = trim($raw);
        if ($val === '') {
            return '';
        }

        if (str_starts_with($val, 'http://') || str_starts_with($val, 'https://')) {
            return $val;
        }

        $cleanPath = ltrim(preg_replace('#^/?storage/#', '', $val), '/');
        return asset('storage/' . $cleanPath);
    }

    private function resolveCompletedProofPath(object $ord, ?object $deliveryRow): ?string
    {
        $proofColumns = [
            'delivery_proof_photo',
            'proof_photo',
            'delivery_proof',
            'photo_path',
            'photo',
            'image_path',
            'image',
        ];

        if ($deliveryRow) {
            foreach ($proofColumns as $col) {
                if (!empty($deliveryRow->{$col}) && is_scalar($deliveryRow->{$col}) && trim((string) $deliveryRow->{$col}) !== '') {
                    return trim((string) $deliveryRow->{$col});
                }
            }
        }

        foreach ($proofColumns as $col) {
            if (!empty($ord->{$col}) && is_scalar($ord->{$col}) && trim((string) $ord->{$col}) !== '') {
                return trim((string) $ord->{$col});
            }
        }

        foreach (['order_delivery_proof_' . $ord->id, 'delivery_proof_' . $ord->id] as $sessKey) {
            if (session()->has($sessKey)) {
                $sessVal = session($sessKey);
                if (!empty($sessVal) && is_scalar($sessVal) && trim((string) $sessVal) !== '') {
                    return trim((string) $sessVal);
                }
            }
        }

        if (strtolower((string) ($ord->status ?? '')) === 'completed') {
            $candidateDirs = [
                'delivery_proofs',
                'deliveries/proofs',
                'orders/delivery_proofs',
                'proofs',
                'deliveries',
            ];

            foreach ($candidateDirs as $dir) {
                if (!Storage::disk('public')->exists($dir)) {
                    continue;
                }
                $files = Storage::disk('public')->files($dir);
                $orderIdStr = (string) ($ord->id ?? '');
                $orderCodeStr = strtolower((string) ($ord->order_code ?? ''));
                $orderCodeUnderscore = strtolower(str_replace('-', '_', (string) ($ord->order_code ?? '')));

                foreach (array_reverse($files) as $file) {
                    $lowerFile = strtolower($file);
                    if (
                        ($orderIdStr !== '' && (str_contains($lowerFile, 'order_' . $orderIdStr) || str_contains($lowerFile, 'delivery_' . ($deliveryRow->id ?? 0)))) ||
                        ($orderCodeStr !== '' && (str_contains($lowerFile, $orderCodeStr) || ($orderCodeUnderscore !== '' && str_contains($lowerFile, $orderCodeUnderscore))))
                    ) {
                        return $file;
                    }
                }
            }
        }

        return null;
    }

    private function loadStorePaymentConfig($store): array
    {
        $allMethods = ['cod', 'qris', 'dana', 'ovo', 'shopeepay'];
        $defaults = [
            'enabled' => $allMethods,
            'qris_info' => '',
            'qris_image' => '',
            'dana_number' => '',
            'ovo_number' => '',
            'shopeepay_number' => '',
        ];

        if (!$store) {
            return $defaults;
        }

        $saved = null;

        if (Schema::hasColumn('stores', 'payment_methods') && !empty($store->payment_methods)) {
            $decoded = is_array($store->payment_methods)
                ? $store->payment_methods
                : json_decode((string) $store->payment_methods, true);
            if (is_array($decoded)) {
                $saved = $decoded;
            }
        }

        $sessionCfg = session('mitra_payment_config_' . $store->id);
        if (is_array($sessionCfg)) {
            $saved = array_merge(is_array($saved) ? $saved : [], $sessionCfg);
        }

        if (!$saved && session()->has('mitra_payment_methods_' . $store->id)) {
            $oldSess = session('mitra_payment_methods_' . $store->id);
            if (is_array($oldSess)) {
                $saved = ['enabled' => $oldSess];
            }
        }

        if (!is_array($saved)) {
            return $defaults;
        }

        if (array_is_list($saved)) {
            $enabled = array_values(array_intersect(
                array_map(fn ($m) => strtolower(trim((string) $m)), $saved),
                $allMethods
            ));
            $defaults['enabled'] = count($enabled) > 0 ? $enabled : $allMethods;
            return $defaults;
        }

        if (!empty($saved['enabled']) && is_array($saved['enabled'])) {
            $enabled = array_values(array_intersect(
                array_map(fn ($m) => strtolower(trim((string) $m)), $saved['enabled']),
                $allMethods
            ));
            if (count($enabled) > 0) {
                $defaults['enabled'] = $enabled;
            }
        }

        foreach (['qris_info', 'dana_number', 'ovo_number', 'shopeepay_number'] as $field) {
            if (isset($saved[$field])) {
                $defaults[$field] = trim((string) $saved[$field]);
            }
        }

        if (!empty($saved['qris_image'])) {
            $defaults['qris_image'] = $this->normalizeQrisUrl((string) $saved['qris_image']);
        }

        return $defaults;
    }

    private function getStoreOwnerUserId($store): ?int
    {
        if (!$store) {
            return null;
        }
        foreach (['user_id', 'owner_id'] as $col) {
            if (isset($store->{$col}) && !empty($store->{$col})) {
                return (int) $store->{$col};
            }
        }
        return null;
    }

    public function dashboard()
    {
        $userId = auth()->id();
        $this->ensureRejectMessagesTable();
        $this->ensureUserReportsTable();
        $this->ensureCourierReviewsTable();
        $this->cancelExpiredCodOrdersForCustomer($userId);

        $storesQuery = DB::table('stores');
        $storesQuery = $this->applyVerifiedStoreFilter($storesQuery);

        $storeBindings = [];
        $storePaymentConfigs = [];
        $stores = $storesQuery
            ->orderByDesc('is_open')
            ->orderByDesc('rating')
            ->get()
            ->map(function ($store, $idx) use (&$storeBindings, &$storePaymentConfigs) {
                if (Schema::hasTable('store_reviews')) {
                    $avgReview = DB::table('store_reviews')->where('store_id', $store->id)->avg('rating');
                    if ($avgReview !== null) {
                        $store->rating = round((float) $avgReview, 2);
                    }
                }

                $store->latitude = $store->latitude ?? (0.5702 + ($idx * 0.0045));
                $store->longitude = $store->longitude ?? (101.4255 + ($idx * 0.0038));
                $storeBindings[$store->id] = $this->loadStoreBindings($store);
                $storePaymentConfigs[$store->id] = $this->loadStorePaymentConfig($store);
                return $store;
            });

        $pricings = DB::table('print_pricings')->get()->groupBy('store_id');

        $reviewsByOrder = Schema::hasTable('store_reviews')
            ? DB::table('store_reviews')
                ->where('customer_id', $userId)
                ->get()
                ->keyBy('order_id')
            : collect();

        $courierReviewsByOrder = Schema::hasTable('courier_reviews')
            ? DB::table('courier_reviews')
                ->where('customer_id', $userId)
                ->orderByDesc('id')
                ->get()
                ->keyBy('order_id')
            : collect();

        $reportedOrderKeys = Schema::hasTable('user_reports')
            ? DB::table('user_reports')
                ->where('reporter_id', $userId)
                ->get()
                ->map(fn ($r) => ($r->order_id ?? 0) . ':' . ($r->reported_role ?? ''))
                ->flip()
            : collect();

        $hasDeliveriesTable = Schema::hasTable('deliveries');
        $hasCourierIdCol = $hasDeliveriesTable && Schema::hasColumn('deliveries', 'courier_id');

        $deliveriesByOrderId = $hasDeliveriesTable
            ? DB::table('deliveries')
                ->orderByDesc('id')
                ->get()
                ->groupBy('order_id')
                ->map(fn ($rows) => $rows->first())
            : collect();

        $ordersQuery = DB::table('orders')
            ->join('stores', 'orders.store_id', '=', 'stores.id')
            ->leftJoin('deliveries', 'orders.id', '=', 'deliveries.order_id')
            ->leftJoin('order_items', 'orders.id', '=', 'order_items.order_id');

        if ($hasCourierIdCol) {
            $ordersQuery->leftJoin('users as kurir_users', 'deliveries.courier_id', '=', 'kurir_users.id');
        }

        $selectCols = [
            'orders.*',
            'stores.name as store_name',
            'stores.address as store_address',
            'deliveries.status as delivery_status',
            'deliveries.delivery_address',
            'order_items.original_filename',
            'order_items.total_pages',
            'order_items.copies',
            'order_items.paper_size',
            'order_items.color_mode',
            'order_items.print_side',
            'order_items.binding_type',
        ];

        if ($hasDeliveriesTable) {
            foreach (['delivery_proof_photo', 'proof_photo', 'delivery_proof', 'photo_path'] as $proofCol) {
                if (Schema::hasColumn('deliveries', $proofCol)) {
                    $selectCols[] = "deliveries.$proofCol as delivery_table_$proofCol";
                }
            }
            foreach (['rating', 'courier_rating', 'comment', 'courier_comment', 'review_comment'] as $delRevCol) {
                if (Schema::hasColumn('deliveries', $delRevCol)) {
                    $selectCols[] = "deliveries.$delRevCol as delivery_table_$delRevCol";
                }
            }
        }

        foreach (['user_id', 'owner_id'] as $ownerCol) {
            if (Schema::hasColumn('stores', $ownerCol)) {
                $selectCols[] = "stores.$ownerCol as store_owner_id";
            }
        }

        if ($hasCourierIdCol) {
            $selectCols[] = 'deliveries.courier_id as delivery_courier_id';
            $selectCols[] = 'kurir_users.name as courier_name';
        }

        $orders = $ordersQuery
            ->where('orders.customer_id', $userId)
            ->select($selectCols)
            ->orderByDesc('orders.id')
            ->get()
            ->map(function ($ord) use ($reviewsByOrder, $courierReviewsByOrder, $reportedOrderKeys, $deliveriesByOrderId) {
                $refundStart = $ord->refund_started_at ?? session('order_refund_started_' . $ord->id);
                $ord->refund_deadline_iso = $refundStart ? Carbon::parse($refundStart)->addMinutes(10)->toIso8601String() : null;
                $ord->refund_status_val = $ord->refund_status ?? session('order_refund_status_' . $ord->id, 'waiting_refund');
                $ord->refund_account_val = $ord->refund_account ?? session('order_refund_account_' . $ord->id);

                $deliveryRow = $deliveriesByOrderId->get($ord->id);
                $proofPath = $this->resolveCompletedProofPath($ord, $deliveryRow);
                $ord->delivery_proof_photo = $proofPath;
                $ord->delivery_proof_url = $proofPath ? $this->normalizeQrisUrl($proofPath) : null;

                $existingReview = $reviewsByOrder->get($ord->id);
                $ord->submitted_review = $existingReview;

                $existingCourierReview = $courierReviewsByOrder->get($ord->id);
                if (!$existingCourierReview) {
                    $cRating = $ord->delivery_table_courier_rating
                        ?? ($ord->delivery_table_rating
                        ?? ($ord->courier_rating
                        ?? session('order_courier_rating_' . $ord->id)));
                    $cComment = $ord->delivery_table_courier_review_comment
                        ?? ($ord->delivery_table_courier_comment
                        ?? ($ord->delivery_table_review_comment
                        ?? ($ord->delivery_table_comment
                        ?? ($ord->courier_comment
                        ?? session('order_courier_comment_' . $ord->id, '')))));

                    if (!empty($cRating) && (int) $cRating > 0) {
                        $existingCourierReview = (object) [
                            'rating' => (int) $cRating,
                            'comment' => $cComment,
                        ];
                    }
                }
                $ord->submitted_courier_review = $existingCourierReview;

                $ord->mitra_target_id = $ord->store_owner_id ?? null;
                $ord->kurir_target_id = $ord->delivery_courier_id ?? ($deliveryRow->courier_id ?? null);
                $ord->already_reported_mitra = $reportedOrderKeys->has($ord->id . ':mitra');
                $ord->already_reported_kurir = $reportedOrderKeys->has($ord->id . ':kurir');

                $msgs = Schema::hasTable('order_reject_messages')
                    ? DB::table('order_reject_messages')
                        ->where('order_id', $ord->id)
                        ->orderBy('id')
                        ->get()
                    : collect();
                $ord->reject_messages = $msgs;
                $ord->mitra_initiated_chat = $msgs->where('sender_role', 'mitra')->count() > 0;
                $ord->customer_submitted_account = $msgs->where('sender_role', 'customer')->count() > 0;
                return $ord;
            });

        $splitBills = DB::table('order_split_bills')
            ->join('orders', 'order_split_bills.order_id', '=', 'orders.id')
            ->where('order_split_bills.payer_id', $userId)
            ->select('order_split_bills.*', 'orders.order_code')
            ->orderByDesc('order_split_bills.id')
            ->get();

        return view('dashboards.customer', compact(
            'stores',
            'pricings',
            'storeBindings',
            'storePaymentConfigs',
            'orders',
            'splitBills'
        ));
    }

    public function reportIssue(Request $request, int $orderId)
    {
        $data = $request->validate([
            'target_role' => 'required|in:mitra,kurir',
            'reason' => 'required|string|max:120',
            'description' => 'required|string|min:5|max:1000',
        ]);

        $this->ensureUserReportsTable();
        $userId = auth()->id();

        $order = DB::table('orders')
            ->where('id', $orderId)
            ->where('customer_id', $userId)
            ->first();

        if (!$order) {
            return back()->withErrors(['report' => 'Pesanan tidak ditemukan.']);
        }

        $reportedUserId = null;
        if ($data['target_role'] === 'mitra') {
            $store = DB::table('stores')->where('id', $order->store_id)->first();
            $reportedUserId = $this->getStoreOwnerUserId($store);
        } elseif ($data['target_role'] === 'kurir') {
            if (Schema::hasTable('deliveries') && Schema::hasColumn('deliveries', 'courier_id')) {
                $delivery = DB::table('deliveries')->where('order_id', $order->id)->first();
                if ($delivery && !empty($delivery->courier_id)) {
                    $reportedUserId = (int) $delivery->courier_id;
                }
            }
        }

        if (!$reportedUserId) {
            return back()->withErrors([
                'report' => $data['target_role'] === 'kurir'
                    ? 'Belum ada kurir yang ditugaskan atau terdata pada pesanan ini.'
                    : 'Akun mitra toko pada pesanan ini tidak ditemukan.',
            ]);
        }

        $alreadyReported = DB::table('user_reports')
            ->where('reporter_id', $userId)
            ->where('order_id', $order->id)
            ->where('reported_role', $data['target_role'])
            ->exists();

        if ($alreadyReported) {
            return back()->withErrors(['report' => 'Anda sudah mengirimkan laporan untuk pihak ini pada pesanan tersebut.']);
        }

        DB::table('user_reports')->insert([
            'reporter_id' => $userId,
            'reported_user_id' => $reportedUserId,
            'reported_role' => $data['target_role'],
            'order_id' => $order->id,
            'reason' => trim($data['reason']),
            'description' => trim($data['description']),
            'status' => 'open',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $label = $data['target_role'] === 'kurir' ? 'kurir' : 'mitra toko';
        return back()->with('success', "Laporan terhadap {$label} untuk pesanan {$order->order_code} berhasil dikirim ke Admin.");
    }

    public function replyRejectMessage(Request $request, int $orderId)
    {
        $data = $request->validate([
            'refund_channel' => 'required|in:bank,dana,ovo,shopeepay',
            'refund_account' => 'required|string|min:4|max:120',
        ]);

        $this->ensureRejectMessagesTable();
        $userId = auth()->id();

        $order = DB::table('orders')
            ->where('id', $orderId)
            ->where('customer_id', $userId)
            ->first();

        if (!$order || $order->status !== 'rejected') {
            return back()->withErrors(['order' => 'Pengisian nomor refund hanya tersedia untuk pesanan yang ditolak oleh toko.'])->with('active_customer_tab', 'riwayat');
        }

        $refundStatus = $order->refund_status ?? session('order_refund_status_' . $order->id, 'waiting_refund');
        if ($refundStatus === 'completed') {
            return back()->withErrors(['order' => 'Sesi room chat refund telah berakhir.'])->with('active_customer_tab', 'riwayat');
        }

        $mitraStarted = DB::table('order_reject_messages')
            ->where('order_id', $order->id)
            ->where('sender_role', 'mitra')
            ->exists();

        if (!$mitraStarted) {
            return back()->withErrors(['order' => 'Percakapan harus dimulai terlebih dahulu oleh pihak toko sebelum Anda dapat mengirim nomor refund.'])->with('active_customer_tab', 'riwayat');
        }

        $channelLabel = strtoupper($data['refund_channel']);
        $accountClean = trim($data['refund_account']);
        $formattedReply = "Nomor Refund ({$channelLabel}): {$accountClean}";

        $now = now();
        DB::table('order_reject_messages')->insert([
            'order_id' => $order->id,
            'sender_id' => $userId,
            'sender_role' => 'customer',
            'message' => $formattedReply,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $updateOrder = ['updated_at' => $now];
        if (Schema::hasColumn('orders', 'refund_account')) {
            $updateOrder['refund_account'] = "{$channelLabel}: {$accountClean}";
        }
        DB::table('orders')->where('id', $order->id)->update($updateOrder);
        session(['order_refund_account_' . $order->id => "{$channelLabel}: {$accountClean}"]);

        return back()
            ->with('success', 'Nomor rekening / e-wallet untuk refund berhasil dikirim. Menunggu proses refund dari toko (maks. 10 menit).')
            ->with('active_customer_tab', 'riwayat');
    }

    public function createOrder(Request $request)
    {
        $data = $request->validate([
            'store_id' => 'required|exists:stores,id',
            'payment_method' => 'required|in:cod,qris,dana,ovo,shopeepay',
            'payment_proof' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'document' => 'required|file|mimes:pdf,doc,docx,ppt,pptx|max:20480',
            'total_pages' => 'required|integer|min:1',
            'copies' => 'required|integer|min:1',
            'paper_size' => 'required|in:A4,A5,F4',
            'color_mode' => 'required|in:bw,color',
            'print_side' => 'required|in:single,double',
            'binding_type' => 'required|in:none,staple,softcover,hardcover,spiral',
            'binding_color' => 'nullable|string|max:30',
            'delivery_type' => 'required|in:self_pickup,courier',
            'delivery_address' => 'nullable|string|max:500',
            'delivery_lat' => 'nullable|numeric',
            'delivery_lng' => 'nullable|numeric',
            'is_express' => 'nullable|boolean',
            'split_emails' => 'nullable|string',
            'notes' => 'nullable|string',
        ], [
            'document.required' => 'Silakan unggah dokumen terlebih dahulu sebelum membuat pesanan.',
            'store_id.required' => 'Silakan pilih gerai terlebih dahulu.',
        ]);

        if (($data['delivery_type'] ?? 'self_pickup') === 'courier' && empty(trim((string) ($data['delivery_address'] ?? '')))) {
            $latVal = $data['delivery_lat'] ?? null;
            $lngVal = $data['delivery_lng'] ?? null;
            $data['delivery_address'] = ($latVal !== null && $lngVal !== null)
                ? "Pinpoint Lokasi ({$latVal}, {$lngVal})"
                : 'Alamat Pengantaran Kurir (Sesuai Pinpoint)';
        }

        $userId = auth()->id();

        $storeQuery = DB::table('stores')->where('id', $data['store_id']);
        $storeQuery = $this->applyVerifiedStoreFilter($storeQuery);
        $store = $storeQuery->first();

        if (!$store) {
            return back()->withErrors(['store_id' => 'Gerai yang dipilih belum terverifikasi oleh admin atau tidak tersedia.']);
        }

        if (empty($store->is_open)) {
            return back()->withErrors(['store_id' => 'Toko sedang tutup. Silakan pilih gerai lain yang sedang buka.']);
        }

        $payConfig = $this->loadStorePaymentConfig($store);
        $allowedMethods = $payConfig['enabled'] ?? ['cod', 'qris', 'dana', 'ovo', 'shopeepay'];
        $selectedMethod = strtolower($data['payment_method']);
        if (!in_array($selectedMethod, $allowedMethods, true)) {
            return back()->withErrors(['payment_method' => 'Metode pembayaran yang dipilih tidak tersedia untuk gerai ini.']);
        }

        // Hitung ulang tarif cetak & jilid di server
        $pricing = DB::table('print_pricings')
            ->where('store_id', $store->id)
            ->where('paper_size', $data['paper_size'])
            ->where('color_mode', $data['color_mode'])
            ->where('print_side', $data['print_side'])
            ->first();

        if (!$pricing) {
            $pricing = DB::table('print_pricings')
                ->where('store_id', $store->id)
                ->where('paper_size', $data['paper_size'])
                ->where('color_mode', $data['color_mode'])
                ->first();
        }

        $pricePerPage = $pricing ? (int) $pricing->price_per_page : ($data['color_mode'] === 'color' ? 1500 : 500);
        $bindings = $this->loadStoreBindings($store);
        $bindingFee = $data['binding_type'] === 'none' ? 0 : (int) ($bindings[$data['binding_type']] ?? 0);

        $isExpress = $request->boolean('is_express');
        $expressFee = $isExpress ? (int) ($pricing->express_extra_fee ?? 2000) : 0;

        $printSubtotal = ($data['total_pages'] * $pricePerPage * $data['copies']) + ($bindingFee * $data['copies']) + $expressFee;
        $platformFee = 0;

        $deliveryFee = 0;
        $courierEarning = 0;
        $platformDeliveryMargin = 0;
        $distanceToDropoff = null;

        if ($data['delivery_type'] === 'courier') {
            $destLat = isset($data['delivery_lat']) && is_numeric($data['delivery_lat']) ? (float) $data['delivery_lat'] : null;
            $destLng = isset($data['delivery_lng']) && is_numeric($data['delivery_lng']) ? (float) $data['delivery_lng'] : null;

            $distanceToDropoff = $this->calculateDistanceFromStoreToDropoff($store, $destLat, $destLng);

            if ($distanceToDropoff !== null && $distanceToDropoff > 3.0) {
                return back()
                    ->withErrors(['delivery_address' => "Jarak dari gerai {$store->name} ke titik antar ({$distanceToDropoff} km) melebihi batas maksimal 3 km."])
                    ->withInput();
            }

            $deliveryFee = $this->resolveOngkirByStoreDistance($distanceToDropoff);
            $courierEarning = $deliveryFee;
        }

        $totalAmount = $printSubtotal + $deliveryFee;

        $splitEmails = array_filter(array_map('trim', explode(',', $data['split_emails'] ?? '')));
        $splitUsers = [];
        if (count($splitEmails) > 0) {
            $splitUsers = DB::table('users')->whereIn('email', $splitEmails)->where('id', '!=', $userId)->get();
        }

        $totalParticipants = 1 + count($splitUsers);
        $myShare = (int) ceil($totalAmount / $totalParticipants);

        $file = $request->file('document');
        $filePath = $file->store('documents', 'public');
        $originalName = $file->getClientOriginalName();

        $proofPath = null;
        if ($request->hasFile('payment_proof')) {
            $proofPath = $request->file('payment_proof')->store('payment_proofs', 'public');
        }

        $orderCode = 'ORD-' . strtoupper(Str::random(6));
        $orderStatus = count($splitUsers) > 0
            ? 'pending_payment'
            : ($selectedMethod === 'cod' ? 'pending' : 'paid');

        DB::transaction(function () use (
            $data, $selectedMethod, $proofPath, $userId, $store, $isExpress,
            $printSubtotal, $platformFee, $deliveryFee, $courierEarning,
            $platformDeliveryMargin, $distanceToDropoff, $totalAmount,
            $filePath, $originalName, $splitUsers, $myShare, $orderCode, $orderStatus
        ) {
            $orderInsert = [
                'order_code' => $orderCode,
                'customer_id' => $userId,
                'store_id' => $store->id,
                'delivery_type' => $data['delivery_type'],
                'is_express' => $isExpress ? 1 : 0,
                'payment_method' => $selectedMethod,
                'status' => $orderStatus,
                'print_subtotal' => $printSubtotal,
                'platform_fee' => $platformFee,
                'delivery_fee' => $deliveryFee,
                'courier_earning' => $courierEarning,
                'platform_delivery_margin' => $platformDeliveryMargin,
                'total_amount' => $totalAmount,
                'notes' => $data['notes'] ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ];

            if ($proofPath) {
                if (Schema::hasColumn('orders', 'payment_proof')) {
                    $orderInsert['payment_proof'] = $proofPath;
                } elseif (Schema::hasColumn('orders', 'payment_proof_path')) {
                    $orderInsert['payment_proof_path'] = $proofPath;
                }
            }

            $orderId = DB::table('orders')->insertGetId($orderInsert);

            if ($proofPath) {
                session(['order_payment_proof_' . $orderId => $proofPath]);
            }

            DB::table('order_items')->insert([
                'order_id' => $orderId,
                'file_path' => $filePath,
                'original_filename' => $originalName,
                'total_pages' => $data['total_pages'],
                'bw_pages' => $data['color_mode'] === 'bw' ? $data['total_pages'] : 0,
                'color_pages' => $data['color_mode'] === 'color' ? $data['total_pages'] : 0,
                'copies' => $data['copies'],
                'paper_size' => $data['paper_size'],
                'color_mode' => $data['color_mode'],
                'print_side' => $data['print_side'],
                'binding_type' => $data['binding_type'],
                'binding_color' => $data['binding_color'] ?? null,
                'subtotal' => $printSubtotal,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            if ($data['delivery_type'] === 'courier') {
                $deliveryInsert = [
                    'order_id' => $orderId,
                    'pickup_address' => $store->address,
                    'delivery_address' => $data['delivery_address'],
                    'distance_km' => $distanceToDropoff ?? 1.00,
                    'status' => 'available',
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
                if (Schema::hasColumn('deliveries', 'delivery_fee')) {
                    $deliveryInsert['delivery_fee'] = $deliveryFee;
                }
                if (Schema::hasColumn('deliveries', 'courier_earning')) {
                    $deliveryInsert['courier_earning'] = $courierEarning;
                }
                if (Schema::hasColumn('deliveries', 'delivery_lat') && isset($data['delivery_lat'])) {
                    $deliveryInsert['delivery_lat'] = $data['delivery_lat'];
                }
                if (Schema::hasColumn('deliveries', 'delivery_lng') && isset($data['delivery_lng'])) {
                    $deliveryInsert['delivery_lng'] = $data['delivery_lng'];
                }
                DB::table('deliveries')->insert($deliveryInsert);
            }

            if (count($splitUsers) > 0) {
                $sharePerMember = (int) floor(($totalAmount - $myShare) / count($splitUsers));
                foreach ($splitUsers as $member) {
                    DB::table('order_split_bills')->insert([
                        'order_id' => $orderId,
                        'payer_id' => $member->id,
                        'amount_due' => $sharePerMember,
                        'status' => 'unpaid',
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        });

        $receiptData = [
            'order_code' => $orderCode,
            'store_name' => $store->name,
            'store_address' => $store->address,
            'filename' => $originalName,
            'total_pages' => (int) $data['total_pages'],
            'copies' => (int) $data['copies'],
            'paper_size' => $data['paper_size'],
            'color_mode' => $data['color_mode'],
            'print_side' => $data['print_side'],
            'binding_type' => $data['binding_type'],
            'delivery_type' => $data['delivery_type'],
            'delivery_address' => $data['delivery_address'] ?? '',
            'payment_method' => strtoupper($selectedMethod),
            'has_proof' => (bool) $proofPath,
            'print_subtotal' => $printSubtotal,
            'platform_fee' => $platformFee,
            'delivery_fee' => $deliveryFee,
            'total_amount' => $totalAmount,
            'created_at' => now()->format('d M Y H:i'),
        ];

        $methodLabel = strtoupper($selectedMethod);
        return back()
            ->with('success', "Pesanan {$orderCode} berhasil dibuat dengan metode pembayaran {$methodLabel}!")
            ->with('latest_receipt', $receiptData);
    }

    public function paySplitBill(int $id)
    {
        $userId = auth()->id();
        $bill = DB::table('order_split_bills')->where('id', $id)->where('payer_id', $userId)->where('status', 'unpaid')->first();

        if (!$bill) {
            return back()->withErrors(['split' => 'Tagihan patungan tidak ditemukan atau sudah dibayar.']);
        }

        DB::transaction(function () use ($bill) {
            DB::table('order_split_bills')->where('id', $bill->id)->update(['status' => 'paid', 'paid_at' => now()]);

            $unpaidCount = DB::table('order_split_bills')->where('order_id', $bill->order_id)->where('status', 'unpaid')->count();
            if ($unpaidCount === 0) {
                DB::table('orders')->where('id', $bill->order_id)->update(['status' => 'paid']);
            }
        });

        return back()->with('success', 'Tagihan patungan berhasil dibayar!');
    }

    public function submitReview(Request $request, int $orderId)
    {
        $data = $request->validate([
            'target' => 'nullable|string|in:store,courier,kurir',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:500',
        ]);

        $userId = auth()->id();
        $rawTarget = strtolower(trim((string) ($request->input('target') ?: ($data['target'] ?? 'store'))));
        $target = in_array($rawTarget, ['courier', 'kurir'], true) ? 'courier' : 'store';

        $order = DB::table('orders')
            ->where('id', $orderId)
            ->where('customer_id', $userId)
            ->whereIn('status', ['completed', 'rejected'])
            ->first();

        if (!$order) {
            return back()
                ->withErrors(['review' => 'Pesanan tidak ditemukan atau statusnya belum selesai.'])
                ->with('active_customer_tab', 'riwayat');
        }

        if ($target === 'courier') {
            $this->ensureCourierReviewsTable();

            $delivery = Schema::hasTable('deliveries')
                ? DB::table('deliveries')->where('order_id', $order->id)->orderByDesc('id')->first()
                : null;

            $courierId = null;
            if ($delivery && isset($delivery->courier_id) && !empty($delivery->courier_id)) {
                $courierId = (int) $delivery->courier_id;
            } elseif (isset($order->courier_id) && !empty($order->courier_id)) {
                $courierId = (int) $order->courier_id;
            }

            if (!$courierId) {
                return back()
                    ->withErrors(['review' => 'Kurir pada pesanan ini tidak terdata sehingga rating belum bisa disimpan.'])
                    ->with('active_customer_tab', 'riwayat');
            }

            $alreadyCourierReviewed = Schema::hasTable('courier_reviews')
                ? DB::table('courier_reviews')
                    ->where('order_id', $order->id)
                    ->where('customer_id', $userId)
                    ->exists()
                : false;

            $sessionAlreadyReviewed = session()->has('order_courier_rating_' . $order->id);

            if ($alreadyCourierReviewed || $sessionAlreadyReviewed) {
                return back()
                    ->withErrors(['review' => 'Rating untuk kurir pada pesanan ini sudah pernah dikirim dan tidak dapat diubah lagi.'])
                    ->with('active_customer_tab', 'riwayat');
            }

            $commentClean = isset($data['comment']) ? trim((string) $data['comment']) : null;
            if ($commentClean === '') {
                $commentClean = null;
            }

            if (Schema::hasTable('courier_reviews')) {
                DB::table('courier_reviews')->insert([
                    'order_id' => $order->id,
                    'delivery_id' => $delivery->id ?? null,
                    'courier_id' => $courierId,
                    'customer_id' => $userId,
                    'rating' => (int) $data['rating'],
                    'comment' => $commentClean,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            if ($delivery && Schema::hasTable('deliveries')) {
                $delUpdate = ['updated_at' => now()];
                if (Schema::hasColumn('deliveries', 'courier_rating')) {
                    $delUpdate['courier_rating'] = (int) $data['rating'];
                } elseif (Schema::hasColumn('deliveries', 'rating')) {
                    $delUpdate['rating'] = (int) $data['rating'];
                }
                if ($commentClean !== null) {
                    foreach (['courier_review_comment', 'courier_comment', 'review_comment', 'comment'] as $cCol) {
                        if (Schema::hasColumn('deliveries', $cCol)) {
                            $delUpdate[$cCol] = $commentClean;
                            break;
                        }
                    }
                }
                if (count($delUpdate) > 1) {
                    DB::table('deliveries')->where('id', $delivery->id)->update($delUpdate);
                }
            }

            session([
                'order_courier_rating_' . $order->id => (int) $data['rating'],
                'order_courier_comment_' . $order->id => $commentClean ?? '',
            ]);

            return back()
                ->with('success', 'Rating bintang dan ulasan kurir berhasil disimpan!')
                ->with('active_customer_tab', 'riwayat');
        }

        if (Schema::hasTable('store_reviews')) {
            $alreadyReviewed = DB::table('store_reviews')
                ->where('order_id', $order->id)
                ->where('customer_id', $userId)
                ->exists();

            if ($alreadyReviewed) {
                return back()
                    ->withErrors(['review' => 'Rating untuk toko pada pesanan ini sudah pernah dikirim dan tidak dapat diubah lagi.'])
                    ->with('active_customer_tab', 'riwayat');
            }

            DB::table('store_reviews')->insert([
                'order_id' => $order->id,
                'store_id' => $order->store_id,
                'customer_id' => $userId,
                'rating' => (int) $data['rating'],
                'comment' => $data['comment'] ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $avgRating = DB::table('store_reviews')
                ->where('store_id', $order->store_id)
                ->avg('rating');

            if ($avgRating !== null && Schema::hasColumn('stores', 'rating')) {
                DB::table('stores')
                    ->where('id', $order->store_id)
                    ->update(['rating' => round((float) $avgRating, 2)]);
            }
        }

        return back()
            ->with('success', 'Terima kasih! Rating bintang dan ulasan toko telah tersimpan.')
            ->with('active_customer_tab', 'riwayat');
    }
}