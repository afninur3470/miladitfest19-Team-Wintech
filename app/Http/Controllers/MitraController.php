<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class MitraController extends Controller
{
    private const ALL_PAYMENT_METHODS = ['cod', 'qris', 'dana', 'ovo', 'shopeepay'];

    public const DEFAULT_REJECT_FORMAT = "Pesanan ditolak oleh pihak toko.\nMohon kirimkan nomor rekening bank atau nomor e-wallet Anda untuk pengembalian dana (refund). Waktu tunggu refund: 10 menit.";

    public const REFUND_COMPLETED_MESSAGE = 'pengembalian dana anda sudah berhasil dilakukan mohon untuk di cek kembali, terima kasih';

    // Deteksi kolom pemilik toko agar kompatibel dengan skema owner_id maupun user_id
    private function ownerColumn(): string
    {
        return Schema::hasColumn('stores', 'owner_id') ? 'owner_id' : 'user_id';
    }

    // Pastikan kolom payment_methods tersedia di tabel stores
    private function ensurePaymentMethodsColumn(): bool
    {
        if (!Schema::hasTable('stores')) {
            return false;
        }

        if (Schema::hasColumn('stores', 'payment_methods')) {
            return true;
        }

        try {
            Schema::table('stores', function (Blueprint $table) {
                $table->longText('payment_methods')->nullable();
            });
        } catch (\Throwable $e) {
            return Schema::hasColumn('stores', 'payment_methods');
        }

        return Schema::hasColumn('stores', 'payment_methods');
    }

    // Pastikan kolom status refund tersedia di tabel orders
    private function ensureOrderRefundColumns(): void
    {
        if (!Schema::hasTable('orders')) {
            return;
        }

        try {
            DB::statement("ALTER TABLE `orders` MODIFY COLUMN `status` VARCHAR(40) NOT NULL DEFAULT 'pending'");
        } catch (\Throwable $e) {
            // Abaikan jika kolom sudah bertipe VARCHAR atau tidak diizinkan
        }

        Schema::table('orders', function (Blueprint $table) {
            if (!Schema::hasColumn('orders', 'refund_started_at')) {
                $table->timestamp('refund_started_at')->nullable();
            }
            if (!Schema::hasColumn('orders', 'refund_status')) {
                $table->string('refund_status', 30)->default('none');
            }
            if (!Schema::hasColumn('orders', 'refund_account')) {
                $table->string('refund_account', 120)->nullable();
            }
        });
    }

    // Pastikan tabel pesan penolakan & refund tersedia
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

    // Batalkan otomatis pesanan COD jika lewat 5 menit belum dikonfirmasi
    private function cancelExpiredCodOrders(?int $storeId = null): void
    {
        if (!Schema::hasTable('orders')) {
            return;
        }

        $cutoff = Carbon::now()->subMinutes(5);
        $query = DB::table('orders')
            ->where('payment_method', 'cod')
            ->whereIn('status', ['pending', 'pending_payment', 'paid'])
            ->whereNotNull('created_at')
            ->where('created_at', '<=', $cutoff);

        if ($storeId !== null) {
            $query->where('store_id', $storeId);
        }

        $query->update([
            'status' => 'cancelled',
            'updated_at' => now(),
        ]);
    }

    // Batasi akses unduh dokumen PDF maksimal 10 menit demi privasi pelanggan
    private function isPdfExpiredForPrivacy($createdAt): bool
    {
        if (empty($createdAt)) {
            return false;
        }

        return Carbon::parse($createdAt)->addMinutes(10)->isPast();
    }

    public function downloadOrderDocument(int $orderId)
    {
        $store = DB::table('stores')->where($this->ownerColumn(), auth()->id())->first();
        if (!$store) {
            abort(403);
        }

        $order = DB::table('orders')
            ->leftJoin('order_items', 'orders.id', '=', 'order_items.order_id')
            ->where('orders.id', $orderId)
            ->where('orders.store_id', $store->id)
            ->select('orders.*', 'order_items.file_path', 'order_items.original_filename')
            ->first();

        if (!$order || empty($order->file_path)) {
            abort(404);
        }

        if ($this->isPdfExpiredForPrivacy($order->created_at)) {
            return back()->withErrors(['document' => 'Akses file PDF telah ditutup otomatis setelah 10 menit demi menjaga privasi customer.']);
        }

        $cleanPath = ltrim(preg_replace('#^/?storage/#', '', (string) $order->file_path), '/');
        if (!Storage::disk('public')->exists($cleanPath)) {
            abort(404);
        }

        $fullPath = Storage::disk('public')->path($cleanPath);
        $downloadName = $order->original_filename ?: basename($cleanPath);

        return response()->file($fullPath, [
            'Content-Disposition' => 'inline; filename="' . addslashes($downloadName) . '"',
        ]);
    }

    private function defaultPaymentConfig(): array
    {
        return [
            'enabled' => self::ALL_PAYMENT_METHODS,
            'qris_info' => '',
            'qris_image' => '',
            'dana_number' => '',
            'ovo_number' => '',
            'shopeepay_number' => '',
        ];
    }

    private function publicMediaUrl(string $raw): string
    {
        $val = trim($raw);
        if ($val === '') {
            return '';
        }

        if (str_starts_with($val, 'http://') || str_starts_with($val, 'https://')) {
            $parsedPath = parse_url($val, PHP_URL_PATH) ?: '';
            if (str_contains($parsedPath, '/storage/')) {
                $cleanPath = ltrim(substr($parsedPath, strpos($parsedPath, '/storage/') + 9), '/');
                if ($cleanPath !== '' && Route::has('media.public')) {
                    return route('media.public', ['path' => $cleanPath]);
                }
            }
            return $val;
        }

        $cleanPath = ltrim(preg_replace('#^/?storage/#', '', $val), '/');
        if ($cleanPath === '') {
            return '';
        }

        if (Route::has('media.public')) {
            return route('media.public', ['path' => $cleanPath]);
        }

        return asset('storage/' . $cleanPath);
    }

    private function normalizeQrisUrl(string $raw): string
    {
        return $this->publicMediaUrl($raw);
    }

    private function loadStorePaymentConfig($store): array
    {
        $defaults = $this->defaultPaymentConfig();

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
                self::ALL_PAYMENT_METHODS
            ));
            $defaults['enabled'] = count($enabled) > 0 ? $enabled : self::ALL_PAYMENT_METHODS;
            return $defaults;
        }

        if (!empty($saved['enabled']) && is_array($saved['enabled'])) {
            $enabled = array_values(array_intersect(
                array_map(fn ($m) => strtolower(trim((string) $m)), $saved['enabled']),
                self::ALL_PAYMENT_METHODS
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

    // Ambil murni pendapatan print toko saja (tanpa ongkir kurir)
    private function extractPrintOnlyIncome(object $order): int
    {
        if (isset($order->print_subtotal) && is_numeric($order->print_subtotal)) {
            return max(0, (int) $order->print_subtotal);
        }

        $total = isset($order->total_amount) && is_numeric($order->total_amount) ? (int) $order->total_amount : 0;
        $ongkir = isset($order->delivery_fee) && is_numeric($order->delivery_fee) ? (int) $order->delivery_fee : 0;

        return max(0, $total - $ongkir);
    }

    // Hitung ringkasan total pendapatan print saja (hari, minggu, bulan, tahun)
    private function buildSalesSummary($orders): array
    {
        $now = Carbon::now();
        $dayTotal = 0;
        $weekTotal = 0;
        $monthTotal = 0;
        $yearTotal = 0;

        foreach ($orders as $order) {
            if (in_array($order->status ?? '', ['cancelled', 'rejected', 'full_refund'], true)) {
                continue;
            }
            if (empty($order->created_at)) {
                continue;
            }

            $created = Carbon::parse($order->created_at);
            $amount = $this->extractPrintOnlyIncome($order);

            if ($created->isSameDay($now)) {
                $dayTotal += $amount;
            }

            if ($created->greaterThanOrEqualTo($now->copy()->subDays(6)->startOfDay())) {
                $weekTotal += $amount;
            }

            if ($created->greaterThanOrEqualTo($now->copy()->subDays(29)->startOfDay())) {
                $monthTotal += $amount;
            }

            if ($created->year === $now->year) {
                $yearTotal += $amount;
            }
        }

        return [
            'day' => $dayTotal,
            'week' => $weekTotal,
            'month' => $monthTotal,
            'year' => $yearTotal,
        ];
    }

    // Susun data grafik pendapatan print saja untuk Chart.js
    private function buildSalesChartData($orders): array
    {
        $now = Carbon::now();

        $dayLabels = ['00:00', '03:00', '06:00', '09:00', '12:00', '15:00', '18:00', '21:00'];
        $dayValues = array_fill(0, 8, 0);

        $weekLabels = [];
        $weekKeys = [];
        for ($i = 6; $i >= 0; $i--) {
            $d = $now->copy()->subDays($i);
            $weekLabels[] = $d->translatedFormat('D, d M');
            $weekKeys[] = $d->format('Y-m-d');
        }
        $weekValues = array_fill(0, 7, 0);

        $monthLabels = ['Pekan 1', 'Pekan 2', 'Pekan 3', 'Pekan 4'];
        $monthValues = array_fill(0, 4, 0);

        $yearLabels = [];
        $yearKeys = [];
        for ($m = 11; $m >= 0; $m--) {
            $dt = $now->copy()->subMonths($m);
            $yearLabels[] = $dt->translatedFormat('M Y');
            $yearKeys[] = $dt->format('Y-m');
        }
        $yearValues = array_fill(0, 12, 0);

        foreach ($orders as $order) {
            if (in_array($order->status ?? '', ['cancelled', 'rejected', 'full_refund'], true)) {
                continue;
            }
            if (empty($order->created_at)) {
                continue;
            }

            $created = Carbon::parse($order->created_at);
            $amount = $this->extractPrintOnlyIncome($order);

            if ($created->isSameDay($now)) {
                $slot = min(7, intdiv($created->hour, 3));
                $dayValues[$slot] += $amount;
            }

            $dateStr = $created->format('Y-m-d');
            $weekIdx = array_search($dateStr, $weekKeys, true);
            if ($weekIdx !== false) {
                $weekValues[$weekIdx] += $amount;
            }

            $daysAgo = $created->diffInDays($now, false);
            if ($daysAgo >= 0 && $daysAgo < 30) {
                $bucket = min(3, 3 - intdiv($daysAgo, 8));
                $monthValues[$bucket] += $amount;
            }

            $ymStr = $created->format('Y-m');
            $yearIdx = array_search($ymStr, $yearKeys, true);
            if ($yearIdx !== false) {
                $yearValues[$yearIdx] += $amount;
            }
        }

        return [
            'day' => [
                'label' => 'Hari Ini (' . $now->translatedFormat('d M Y') . ', per 3 jam)',
                'labels' => $dayLabels,
                'values' => $dayValues,
            ],
            'week' => [
                'label' => '7 Hari Terakhir',
                'labels' => $weekLabels,
                'values' => $weekValues,
            ],
            'month' => [
                'label' => '30 Hari Terakhir (Per Pekan)',
                'labels' => $monthLabels,
                'values' => $monthValues,
            ],
            'year' => [
                'label' => '12 Bulan Terakhir',
                'labels' => $yearLabels,
                'values' => $yearValues,
            ],
        ];
    }

    public function dashboard()
    {
        $userId = auth()->id();
        $this->ensurePaymentMethodsColumn();
        $this->ensureOrderRefundColumns();
        $this->ensureRejectMessagesTable();

        $store = DB::table('stores')->where($this->ownerColumn(), $userId)->first();
        if ($store) {
            $this->cancelExpiredCodOrders((int) $store->id);
        }

        $pricings = $store
            ? DB::table('print_pricings')->where('store_id', $store->id)->get()
            : collect();

        $bindings = [
            'staple' => 1000,
            'softcover' => 5000,
            'spiral' => 7000,
            'hardcover' => 15000,
        ];

        if ($store) {
            if (Schema::hasTable('binding_pricings')) {
                $savedBindings = DB::table('binding_pricings')->where('store_id', $store->id)->pluck('price', 'binding_type');
                foreach ($savedBindings as $k => $v) {
                    if (array_key_exists($k, $bindings)) {
                        $bindings[$k] = (int) $v;
                    }
                }
            } elseif (Schema::hasColumn('stores', 'binding_prices') && !empty($store->binding_prices)) {
                $decoded = json_decode($store->binding_prices, true);
                if (is_array($decoded)) {
                    $bindings = array_merge($bindings, array_map('intval', $decoded));
                }
            } elseif (session()->has('mitra_binding_prices_' . $store->id)) {
                $bindings = array_merge($bindings, array_map('intval', session('mitra_binding_prices_' . $store->id)));
            }
        }

        $paymentConfig = $this->loadStorePaymentConfig($store);

        // Ambil pesanan khusus milik toko Mitra ini saja
        $orders = $store
            ? DB::table('orders')
                ->leftJoin('users', 'orders.customer_id', '=', 'users.id')
                ->leftJoin('order_items', 'orders.id', '=', 'order_items.order_id')
                ->where('orders.store_id', $store->id)
                ->select(
                    'orders.*',
                    'users.name as customer_name',
                    'order_items.file_path',
                    'order_items.original_filename'
                )
                ->orderByDesc('orders.id')
                ->get()
                ->map(function ($ord) {
                    $proof = $ord->payment_proof ?? $ord->payment_proof_path ?? session('order_payment_proof_' . $ord->id);
                    $ord->payment_proof_url = $proof ? $this->publicMediaUrl((string) $proof) : null;
                    $ord->print_only_amount = $this->extractPrintOnlyIncome($ord);
                    $ord->pdf_expired = !empty($ord->file_path) && $this->isPdfExpiredForPrivacy($ord->created_at);

                    $deadline = $ord->created_at ? Carbon::parse($ord->created_at)->addMinutes(5) : null;
                    $ord->cod_deadline_iso = $deadline ? $deadline->toIso8601String() : null;

                    $refundStart = $ord->refund_started_at ?? session('order_refund_started_' . $ord->id);
                    $ord->refund_deadline_iso = $refundStart ? Carbon::parse($refundStart)->addMinutes(10)->toIso8601String() : null;
                    $ord->refund_status_val = $ord->refund_status ?? session('order_refund_status_' . $ord->id, 'none');
                    $ord->refund_account_val = $ord->refund_account ?? session('order_refund_account_' . $ord->id);

                    $msgs = Schema::hasTable('order_reject_messages')
                        ? DB::table('order_reject_messages')
                            ->where('order_id', $ord->id)
                            ->orderBy('id')
                            ->get()
                        : collect();
                    $ord->reject_messages = $msgs;
                    $ord->mitra_started_chat = $msgs->where('sender_role', 'mitra')->count() > 0;
                    return $ord;
                })
            : collect();

        $storeReviews = collect();
        $averageStoreRating = $store ? (float) ($store->rating ?? 0) : 0.0;

        if ($store && Schema::hasTable('store_reviews')) {
            $storeReviews = DB::table('store_reviews')
                ->leftJoin('users', 'store_reviews.customer_id', '=', 'users.id')
                ->leftJoin('orders', 'store_reviews.order_id', '=', 'orders.id')
                ->where('store_reviews.store_id', $store->id)
                ->select(
                    'store_reviews.*',
                    'users.name as customer_name',
                    'orders.order_code'
                )
                ->orderByDesc('store_reviews.id')
                ->get();

            if ($storeReviews->count() > 0) {
                $averageStoreRating = round((float) $storeReviews->avg('rating'), 2);
            }
        }

        $salesSummary = $this->buildSalesSummary($orders);
        $salesChart = $this->buildSalesChartData($orders);

        return view('dashboards.mitra', compact(
            'store',
            'pricings',
            'bindings',
            'paymentConfig',
            'orders',
            'storeReviews',
            'averageStoreRating',
            'salesSummary',
            'salesChart'
        ));
    }

    public function confirmOrder(Request $request, int $orderId)
    {
        $data = $request->validate([
            'action' => 'required|in:accept,reject',
        ]);

        $this->ensureOrderRefundColumns();
        $this->ensureRejectMessagesTable();

        $store = DB::table('stores')->where($this->ownerColumn(), auth()->id())->first();
        if (!$store) {
            return back()->withErrors(['store' => 'Data gerai mitra belum ditemukan.']);
        }

        $this->cancelExpiredCodOrders((int) $store->id);

        $order = DB::table('orders')
            ->where('id', $orderId)
            ->where('store_id', $store->id)
            ->first();

        if (!$order) {
            return back()->withErrors(['order' => 'Pesanan tidak ditemukan.']);
        }

        if ($order->status === 'cancelled') {
            return back()->withErrors(['order' => 'Pesanan COD sudah otomatis dibatalkan karena melewati batas waktu konfirmasi 5 menit.']);
        }

        $isCod = strtolower((string) ($order->payment_method ?? 'cod')) === 'cod';
        $isPaid = !$isCod || !empty($order->payment_proof) || ($order->status === 'paid');

        if ($data['action'] === 'accept') {
            DB::table('orders')
                ->where('id', $order->id)
                ->update([
                    'status' => 'processing',
                    'updated_at' => now(),
                ]);

            return back()->with('success', "Pesanan {$order->order_code} diterima dan masuk antrean cetak.");
        }

        // Jika ditolak dan sudah dibayar, buka sesi chat refund otomatis 10 menit
        $now = now();
        $updateOrder = [
            'status' => 'rejected',
            'updated_at' => $now,
        ];

        if ($isPaid) {
            if (Schema::hasColumn('orders', 'refund_started_at')) {
                $updateOrder['refund_started_at'] = $now;
            }
            if (Schema::hasColumn('orders', 'refund_status')) {
                $updateOrder['refund_status'] = 'waiting_refund';
            }
            session([
                'order_refund_started_' . $order->id => $now->toIso8601String(),
                'order_refund_status_' . $order->id => 'waiting_refund',
            ]);

            $alreadyHasMitraMsg = DB::table('order_reject_messages')
                ->where('order_id', $order->id)
                ->where('sender_role', 'mitra')
                ->exists();

            if (!$alreadyHasMitraMsg) {
                DB::table('order_reject_messages')->insert([
                    'order_id' => $order->id,
                    'sender_id' => auth()->id(),
                    'sender_role' => 'mitra',
                    'message' => self::DEFAULT_REJECT_FORMAT,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }

        DB::table('orders')->where('id', $order->id)->update($updateOrder);

        return back()->with('success', $isPaid
            ? "Pesanan {$order->order_code} ditolak dan dipindahkan ke Riwayat Pesanan. Room chat refund dapat dibuka lewat tombol Lihat Bukti Pembatalan."
            : "Pesanan COD {$order->order_code} ditolak dan dipindahkan ke Riwayat Pesanan.");
    }

    public function sendRejectMessage(Request $request, int $orderId)
    {
        $data = $request->validate([
            'message' => 'required|string|max:1000',
        ]);

        $this->ensureOrderRefundColumns();
        $this->ensureRejectMessagesTable();

        $store = DB::table('stores')->where($this->ownerColumn(), auth()->id())->first();
        if (!$store) {
            return back()->withErrors(['store' => 'Data gerai mitra belum ditemukan.']);
        }

        $order = DB::table('orders')
            ->where('id', $orderId)
            ->where('store_id', $store->id)
            ->first();

        if (!$order || $order->status !== 'rejected') {
            return back()->withErrors(['order' => 'Room chat refund hanya aktif untuk pesanan yang ditolak.']);
        }

        $refundStatus = $order->refund_status ?? session('order_refund_status_' . $order->id, 'waiting_refund');
        if ($refundStatus === 'completed') {
            return back()->withErrors(['order' => 'Sesi room chat refund sudah berakhir.']);
        }

        DB::table('order_reject_messages')->insert([
            'order_id' => $order->id,
            'sender_id' => auth()->id(),
            'sender_role' => 'mitra',
            'message' => trim($data['message']),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Format pesan penolakan / permintaan refund terkirim ke customer.');
    }

    public function completeRefundSession(int $orderId)
    {
        $this->ensureOrderRefundColumns();
        $this->ensureRejectMessagesTable();

        $store = DB::table('stores')->where($this->ownerColumn(), auth()->id())->first();
        if (!$store) {
            return back()->withErrors(['store' => 'Data gerai mitra belum ditemukan.']);
        }

        $order = DB::table('orders')
            ->where('id', $orderId)
            ->where('store_id', $store->id)
            ->first();

        if (!$order || $order->status !== 'rejected') {
            return back()->withErrors(['order' => 'Konfirmasi refund hanya tersedia untuk pesanan yang ditolak.']);
        }

        $now = now();

        DB::table('order_reject_messages')->insert([
            'order_id' => $order->id,
            'sender_id' => auth()->id(),
            'sender_role' => 'mitra',
            'message' => self::REFUND_COMPLETED_MESSAGE,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $updateOrder = ['updated_at' => $now];
        if (Schema::hasColumn('orders', 'refund_status')) {
            $updateOrder['refund_status'] = 'completed';
        }
        DB::table('orders')->where('id', $order->id)->update($updateOrder);
        session(['order_refund_status_' . $order->id => 'completed']);

        return back()->with('success', 'Pengembalian dana dikonfirmasi selesai dan sesi room chat telah ditutup.');
    }

    public function savePaymentMethods(Request $request)
    {
        $data = $request->validate([
            'payment_methods' => 'required|array|min:1',
            'payment_methods.*' => 'in:cod,qris,dana,ovo,shopeepay',
            'qris_info' => 'nullable|string|max:255',
            'qris_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'dana_number' => 'nullable|string|max:60',
            'ovo_number' => 'nullable|string|max:60',
            'shopeepay_number' => 'nullable|string|max:60',
        ]);

        $this->ensurePaymentMethodsColumn();
        $store = DB::table('stores')->where($this->ownerColumn(), auth()->id())->first();
        if (!$store) {
            return back()->withErrors(['store' => 'Data gerai mitra belum ditemukan.']);
        }

        $existingConfig = $this->loadStorePaymentConfig($store);
        $qrisImageUrl = $existingConfig['qris_image'] ?? '';

        if ($request->hasFile('qris_image')) {
            $storedPath = $request->file('qris_image')->store('qris', 'public');
            $qrisImageUrl = $this->publicMediaUrl($storedPath);
        }

        $config = [
            'enabled' => array_values(array_unique(array_map('strtolower', $data['payment_methods']))),
            'qris_info' => trim((string) ($data['qris_info'] ?? '')),
            'qris_image' => $qrisImageUrl,
            'dana_number' => trim((string) ($data['dana_number'] ?? '')),
            'ovo_number' => trim((string) ($data['ovo_number'] ?? '')),
            'shopeepay_number' => trim((string) ($data['shopeepay_number'] ?? '')),
        ];

        $updatePayload = ['updated_at' => now()];
        if (Schema::hasColumn('stores', 'payment_methods')) {
            $updatePayload['payment_methods'] = json_encode($config);
        }

        DB::table('stores')->where('id', $store->id)->update($updatePayload);
        session(['mitra_payment_config_' . $store->id => $config]);

        return back()->with('success', 'Metode pembayaran, gambar QRIS & nomor tujuan gerai berhasil disimpan.');
    }

    public function toggleStore()
    {
        $store = DB::table('stores')->where($this->ownerColumn(), auth()->id())->first();

        if ($store) {
            DB::table('stores')->where('id', $store->id)->update([
                'is_open' => !((bool) $store->is_open),
                'updated_at' => now(),
            ]);
        }

        return back()->with('success', 'Status buka/tutup gerai berhasil diperbarui.');
    }

    public function savePricing(Request $request)
    {
        $data = $request->validate([
            'paper_size' => 'required|in:A4,A5,F4',
            'color_mode' => 'required|in:bw,color',
            'print_side' => 'required|in:single,double',
            'price_per_page' => 'required|integer|min:100',
        ]);

        $store = DB::table('stores')->where($this->ownerColumn(), auth()->id())->first();
        if (!$store) {
            return back()->withErrors(['store' => 'Data gerai mitra belum ditemukan.']);
        }

        DB::table('print_pricings')->updateOrInsert(
            [
                'store_id' => $store->id,
                'paper_size' => $data['paper_size'],
                'color_mode' => $data['color_mode'],
                'print_side' => $data['print_side'],
            ],
            [
                'price_per_page' => $data['price_per_page'],
                'updated_at' => now(),
                'created_at' => now(),
            ]
        );

        return back()->with('success', 'Tarif cetak berhasil disimpan.');
    }

    public function saveBindingPricing(Request $request)
    {
        $data = $request->validate([
            'bindings' => 'required|array',
            'bindings.staple' => 'required|integer|min:0',
            'bindings.softcover' => 'required|integer|min:0',
            'bindings.spiral' => 'required|integer|min:0',
            'bindings.hardcover' => 'required|integer|min:0',
        ]);

        $store = DB::table('stores')->where($this->ownerColumn(), auth()->id())->first();
        if (!$store) {
            return back()->withErrors(['store' => 'Data gerai mitra belum ditemukan.']);
        }

        if (Schema::hasTable('binding_pricings')) {
            foreach ($data['bindings'] as $type => $price) {
                DB::table('binding_pricings')->updateOrInsert(
                    ['store_id' => $store->id, 'binding_type' => $type],
                    ['price' => $price, 'updated_at' => now(), 'created_at' => now()]
                );
            }
        } elseif (Schema::hasColumn('stores', 'binding_prices')) {
            DB::table('stores')->where('id', $store->id)->update([
                'binding_prices' => json_encode($data['bindings']),
                'updated_at' => now(),
            ]);
        } else {
            session(['mitra_binding_prices_' . $store->id => $data['bindings']]);
        }

        return back()->with('success', 'Standar tarif jilid gerai berhasil diperbarui.');
    }

    public function updateOrderStatus(Request $request, int $orderId)
    {
        $data = $request->validate([
            'status' => 'required|string',
        ]);

        $store = DB::table('stores')->where($this->ownerColumn(), auth()->id())->first();
        if ($store) {
            DB::table('orders')
                ->where('id', $orderId)
                ->where('store_id', $store->id)
                ->update([
                    'status' => $data['status'],
                    'updated_at' => now(),
                ]);
        }

        return back()->with('success', 'Status pesanan berhasil diperbarui.');
    }
}