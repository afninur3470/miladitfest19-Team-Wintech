<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AdminController extends Controller
{
    private function getStoreOwnerColumn(): ?string
    {
        if (!Schema::hasTable('stores')) {
            return null;
        }
        if (Schema::hasColumn('stores', 'user_id')) {
            return 'user_id';
        }
        if (Schema::hasColumn('stores', 'owner_id')) {
            return 'owner_id';
        }
        return null;
    }

    private function storageUrl(?string $path): ?string
    {
        if (!$path) {
            return null;
        }
        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }
        $clean = ltrim(preg_replace('#^/?storage/#', '', $path), '/');
        return asset('storage/' . $clean);
    }

    private function buildRegistrationCharts(string $role): array
    {
        $now = Carbon::now();

        $dailyLabels = [];
        $dailyCounts = [];
        for ($i = 6; $i >= 0; $i--) {
            $day = $now->copy()->subDays($i);
            $dailyLabels[] = $day->translatedFormat('d M');
            $dailyCounts[] = Schema::hasTable('users')
                ? DB::table('users')
                    ->where('role', $role)
                    ->whereDate('created_at', $day->toDateString())
                    ->count()
                : 0;
        }

        $weeklyLabels = [];
        $weeklyCounts = [];
        for ($i = 7; $i >= 0; $i--) {
            $startOfWeek = $now->copy()->subWeeks($i)->startOfWeek(Carbon::MONDAY);
            $endOfWeek = $startOfWeek->copy()->endOfWeek(Carbon::SUNDAY);
            $weeklyLabels[] = 'Mgg ' . $startOfWeek->format('d/m');
            $weeklyCounts[] = Schema::hasTable('users')
                ? DB::table('users')
                    ->where('role', $role)
                    ->whereBetween('created_at', [$startOfWeek->startOfDay(), $endOfWeek->endOfDay()])
                    ->count()
                : 0;
        }

        $monthlyLabels = [];
        $monthlyCounts = [];
        for ($i = 11; $i >= 0; $i--) {
            $month = $now->copy()->subMonths($i);
            $monthlyLabels[] = $month->translatedFormat('M Y');
            $monthlyCounts[] = Schema::hasTable('users')
                ? DB::table('users')
                    ->where('role', $role)
                    ->whereYear('created_at', $month->year)
                    ->whereMonth('created_at', $month->month)
                    ->count()
                : 0;
        }

        $yearlyLabels = [];
        $yearlyCounts = [];
        for ($i = 4; $i >= 0; $i--) {
            $year = $now->year - $i;
            $yearlyLabels[] = (string) $year;
            $yearlyCounts[] = Schema::hasTable('users')
                ? DB::table('users')
                    ->where('role', $role)
                    ->whereYear('created_at', $year)
                    ->count()
                : 0;
        }

        return [
            'daily' => ['labels' => $dailyLabels, 'data' => $dailyCounts],
            'weekly' => ['labels' => $weeklyLabels, 'data' => $weeklyCounts],
            'monthly' => ['labels' => $monthlyLabels, 'data' => $monthlyCounts],
            'yearly' => ['labels' => $yearlyLabels, 'data' => $yearlyCounts],
        ];
    }

    public function dashboard()
    {
        $ownerCol = $this->getStoreOwnerColumn();
        $hasUsers = Schema::hasTable('users');
        $hasStores = Schema::hasTable('stores');
        $hasOrders = Schema::hasTable('orders');
        $hasUserStatus = $hasUsers && Schema::hasColumn('users', 'status');

        $customerActiveCount = $hasUsers
            ? DB::table('users')->where('role', 'customer')->when($hasUserStatus, fn ($q) => $q->where('status', 'active'))->count()
            : 0;
        $mitraActiveCount = $hasUsers
            ? DB::table('users')->where('role', 'mitra')->when($hasUserStatus, fn ($q) => $q->where('status', 'active'))->count()
            : 0;
        $kurirActiveCount = $hasUsers
            ? DB::table('users')->where('role', 'kurir')->when($hasUserStatus, fn ($q) => $q->where('status', 'active'))->count()
            : 0;

        $verifiedStoresCount = 0;
        if ($hasStores) {
            $verifiedStoresQuery = DB::table('stores');
            if (Schema::hasColumn('stores', 'verification_status')) {
                $verifiedStoresQuery->whereIn('stores.verification_status', ['approved', 'verified']);
            } elseif (Schema::hasColumn('stores', 'is_verified')) {
                $verifiedStoresQuery->where('stores.is_verified', 1);
            } elseif ($ownerCol && $hasUserStatus) {
                $verifiedStoresQuery->join('users', "stores.$ownerCol", '=', 'users.id')
                    ->where('users.status', 'active');
            }
            $verifiedStoresCount = $verifiedStoresQuery->count();
        }

        $completedOrdersCount = $hasOrders
            ? DB::table('orders')->where('status', 'completed')->count()
            : 0;

        $mitraTotalRegistered = $hasUsers ? DB::table('users')->where('role', 'mitra')->count() : 0;
        $mitraVerifiedCount = ($hasUsers && $hasUserStatus) ? DB::table('users')->where('role', 'mitra')->where('status', 'active')->count() : 0;
        $mitraRejectedCount = ($hasUsers && $hasUserStatus) ? DB::table('users')->where('role', 'mitra')->where('status', 'rejected')->count() : 0;
        $mitraPendingCount = ($hasUsers && $hasUserStatus) ? DB::table('users')->where('role', 'mitra')->where('status', 'pending')->count() : 0;
        $mitraSuspendedCount = ($hasUsers && $hasUserStatus) ? DB::table('users')->where('role', 'mitra')->where('status', 'suspended')->count() : 0;

        $kurirTotalRegistered = $hasUsers ? DB::table('users')->where('role', 'kurir')->count() : 0;
        $kurirVerifiedCount = ($hasUsers && $hasUserStatus) ? DB::table('users')->where('role', 'kurir')->where('status', 'active')->count() : 0;
        $kurirRejectedCount = ($hasUsers && $hasUserStatus) ? DB::table('users')->where('role', 'kurir')->where('status', 'rejected')->count() : 0;
        $kurirPendingCount = ($hasUsers && $hasUserStatus) ? DB::table('users')->where('role', 'kurir')->where('status', 'pending')->count() : 0;
        $kurirSuspendedCount = ($hasUsers && $hasUserStatus) ? DB::table('users')->where('role', 'kurir')->where('status', 'suspended')->count() : 0;

        $stats = [
            'customer_active' => $customerActiveCount,
            'mitra_total' => $mitraTotalRegistered,
            'mitra_verified' => $mitraVerifiedCount,
            'kurir_total' => $kurirTotalRegistered,
            'kurir_verified' => $kurirVerifiedCount,
            'verified_stores' => $verifiedStoresCount,
            'completed_orders' => $completedOrdersCount,
        ];

        $registrationBreakdown = [
            'mitra' => [
                'total' => $mitraTotalRegistered,
                'verified' => $mitraVerifiedCount,
                'rejected' => $mitraRejectedCount,
                'pending' => $mitraPendingCount,
                'suspended' => $mitraSuspendedCount,
            ],
            'kurir' => [
                'total' => $kurirTotalRegistered,
                'verified' => $kurirVerifiedCount,
                'rejected' => $kurirRejectedCount,
                'pending' => $kurirPendingCount,
                'suspended' => $kurirSuspendedCount,
            ],
        ];

        $registrationCharts = [
            'mitra' => $this->buildRegistrationCharts('mitra'),
            'kurir' => $this->buildRegistrationCharts('kurir'),
        ];

        $storeCols = [];
        if ($hasStores) {
            foreach (['id as store_id', 'name as store_name', 'address as store_address', 'verification_status'] as $aliasExpr) {
                $rawCol = explode(' as ', $aliasExpr)[0];
                if (Schema::hasColumn('stores', $rawCol)) {
                    $storeCols[] = "stores.$aliasExpr";
                }
            }

            foreach (['latitude', 'longitude', 'landmark', 'operating_hours', 'payout_account', 'ktp_photo_path', 'store_photo_path', 'selfie_ktp_photo', 'business_permit_path', 'rejection_reason', 'is_open'] as $col) {
                if (Schema::hasColumn('stores', $col)) {
                    $storeCols[] = "stores.$col";
                }
            }
        }

        $hasCourierVerif = Schema::hasTable('courier_verifications');
        $courierCols = [];
        if ($hasCourierVerif) {
            foreach ([
                'id as courier_verification_id',
                'nik',
                'sim_number',
                'vehicle_type',
                'plate_number',
                'emergency_contact',
                'address as courier_address',
                'ktp_photo',
                'sim_photo',
                'formal_photo',
                'selfie_ktp_photo',
                'verification_status as courier_verification_status',
                'rejection_reason as courier_rejection_reason',
                'verified_at as courier_verified_at',
            ] as $aliasExpr) {
                $rawCol = explode(' as ', $aliasExpr)[0];
                if (Schema::hasColumn('courier_verifications', $rawCol)) {
                    $courierCols[] = "courier_verifications.$aliasExpr";
                }
            }
        }

        $pendingUsers = collect();
        $managedMitras = collect();
        $managedCouriers = collect();

        if ($hasUsers) {
            $query = DB::table('users')
                ->whereIn('users.role', ['mitra', 'kurir']);

            if ($hasUserStatus) {
                $query->where('users.status', 'pending');
            }

            if ($hasStores && $ownerCol) {
                $query->leftJoin('stores', 'users.id', '=', "stores.$ownerCol");
            }

            if ($hasCourierVerif) {
                $query->leftJoin('courier_verifications', 'users.id', '=', 'courier_verifications.user_id');
            }

            $pendingUsers = $query
                ->select(array_merge([
                    'users.id',
                    'users.name',
                    'users.email',
                    'users.phone',
                    'users.role',
                    'users.status',
                    'users.created_at',
                ], $storeCols, $courierCols))
                ->orderByDesc('users.id')
                ->get()
                ->map(function ($item) {
                    if (isset($item->ktp_photo)) {
                        $item->ktp_photo_url = $this->storageUrl($item->ktp_photo);
                    }
                    if (isset($item->sim_photo)) {
                        $item->sim_photo_url = $this->storageUrl($item->sim_photo);
                    }
                    if (isset($item->formal_photo)) {
                        $item->formal_photo_url = $this->storageUrl($item->formal_photo);
                    }
                    if (isset($item->selfie_ktp_photo)) {
                        $item->selfie_ktp_photo_url = $this->storageUrl($item->selfie_ktp_photo);
                    }
                    return $item;
                });

            if ($hasUserStatus) {
                $managedQuery = DB::table('users')
                    ->whereIn('users.role', ['mitra', 'kurir'])
                    ->whereIn('users.status', ['active', 'suspended']);

                if ($hasStores && $ownerCol) {
                    $managedQuery->leftJoin('stores', 'users.id', '=', "stores.$ownerCol");
                }

                if ($hasCourierVerif) {
                    $managedQuery->leftJoin('courier_verifications', 'users.id', '=', 'courier_verifications.user_id');
                }

                $managedUsers = $managedQuery
                    ->select(array_merge([
                        'users.id',
                        'users.name',
                        'users.email',
                        'users.phone',
                        'users.role',
                        'users.status',
                        'users.created_at',
                    ], $storeCols, $courierCols))
                    ->orderByRaw("CASE WHEN users.status = 'suspended' THEN 0 ELSE 1 END")
                    ->orderByDesc('users.id')
                    ->get();

                $managedMitras = $managedUsers->where('role', 'mitra')->values();
                $managedCouriers = $managedUsers->where('role', 'kurir')->values();
            }
        }

        $pendingCouriers = $pendingUsers->where('role', 'kurir')->values();

        $userReports = collect();
        if (Schema::hasTable('user_reports') && $hasUsers) {
            $reportsQuery = DB::table('user_reports')
                ->leftJoin('users as pelapor', 'user_reports.reporter_id', '=', 'pelapor.id')
                ->leftJoin('users as terlapor', 'user_reports.reported_user_id', '=', 'terlapor.id');

            if ($hasOrders) {
                $reportsQuery->leftJoin('orders', 'user_reports.order_id', '=', 'orders.id');
            }

            $reportSelects = [
                'user_reports.*',
                'pelapor.name as reporter_name',
                'terlapor.name as reported_name',
                'terlapor.status as reported_user_status',
            ];
            if ($hasOrders && Schema::hasColumn('orders', 'order_code')) {
                $reportSelects[] = 'orders.order_code';
            }

            $userReports = $reportsQuery
                ->select($reportSelects)
                ->orderByRaw("CASE WHEN user_reports.status = 'open' THEN 0 ELSE 1 END")
                ->orderByDesc('user_reports.id')
                ->get();
        }

        $promotions = Schema::hasTable('promotions')
            ? DB::table('promotions')->orderByDesc('id')->get()
            : collect();

        return view('dashboards.admin', compact(
            'stats',
            'registrationCharts',
            'registrationBreakdown',
            'pendingUsers',
            'pendingCouriers',
            'managedMitras',
            'managedCouriers',
            'userReports',
            'promotions'
        ));
    }

    public function updateUserStatus(Request $request, int $id)
    {
        $data = $request->validate([
            'status' => 'required|in:active,rejected,suspended',
            'rejection_reason' => 'nullable|string|max:500',
        ]);

        $ownerCol = $this->getStoreOwnerColumn();

        DB::transaction(function () use ($id, $data, $ownerCol) {
            $user = Schema::hasTable('users') ? DB::table('users')->where('id', $id)->first() : null;

            if (Schema::hasTable('users')) {
                DB::table('users')->where('id', $id)->update([
                    'status' => $data['status'],
                    'updated_at' => now(),
                ]);
            }

            if ($ownerCol) {
                $updateStore = [
                    'updated_at' => now(),
                ];

                if ($data['status'] === 'active') {
                    if (Schema::hasColumn('stores', 'is_open')) {
                        $updateStore['is_open'] = 1;
                    }
                    if (Schema::hasColumn('stores', 'verification_status')) {
                        $updateStore['verification_status'] = 'approved';
                    }
                    if (Schema::hasColumn('stores', 'rejection_reason')) {
                        $updateStore['rejection_reason'] = null;
                    }
                } elseif ($data['status'] === 'rejected') {
                    if (Schema::hasColumn('stores', 'is_open')) {
                        $updateStore['is_open'] = 0;
                    }
                    if (Schema::hasColumn('stores', 'verification_status')) {
                        $updateStore['verification_status'] = 'rejected';
                    }
                    if (Schema::hasColumn('stores', 'rejection_reason')) {
                        $updateStore['rejection_reason'] = $data['rejection_reason'] ?? 'Persyaratan pendaftaran belum sesuai.';
                    }
                } elseif ($data['status'] === 'suspended') {
                    if (Schema::hasColumn('stores', 'is_open')) {
                        $updateStore['is_open'] = 0;
                    }
                    if (Schema::hasColumn('stores', 'rejection_reason')) {
                        $updateStore['rejection_reason'] = $data['rejection_reason'] ?? 'Akun dan toko dibekukan oleh admin karena laporan/masalah.';
                    }
                }

                DB::table('stores')->where($ownerCol, $id)->update($updateStore);
            }

            if ($user && ($user->role ?? '') === 'kurir' && Schema::hasTable('courier_verifications')) {
                $updateCourier = ['updated_at' => now()];

                if ($data['status'] === 'active') {
                    if (Schema::hasColumn('courier_verifications', 'verification_status')) {
                        $updateCourier['verification_status'] = 'verified';
                    }
                    if (Schema::hasColumn('courier_verifications', 'rejection_reason')) {
                        $updateCourier['rejection_reason'] = null;
                    }
                    if (Schema::hasColumn('courier_verifications', 'verified_at')) {
                        $updateCourier['verified_at'] = now();
                    }
                } elseif ($data['status'] === 'rejected') {
                    if (Schema::hasColumn('courier_verifications', 'verification_status')) {
                        $updateCourier['verification_status'] = 'rejected';
                    }
                    if (Schema::hasColumn('courier_verifications', 'rejection_reason')) {
                        $updateCourier['rejection_reason'] = $data['rejection_reason'] ?? 'Persyaratan pendaftaran kurir belum sesuai.';
                    }
                } elseif ($data['status'] === 'suspended') {
                    if (Schema::hasColumn('courier_verifications', 'verification_status')) {
                        $updateCourier['verification_status'] = 'suspended';
                    }
                    if (Schema::hasColumn('courier_verifications', 'rejection_reason')) {
                        $updateCourier['rejection_reason'] = $data['rejection_reason'] ?? 'Akun kurir dibekukan oleh admin.';
                    }
                }

                DB::table('courier_verifications')->where('user_id', $id)->update($updateCourier);
            }

            if ($data['status'] === 'suspended' && Schema::hasTable('user_reports')) {
                DB::table('user_reports')
                    ->where('reported_user_id', $id)
                    ->where('status', 'open')
                    ->update([
                        'status' => 'resolved',
                        'admin_note' => $data['rejection_reason'] ?? 'Akun dibekukan oleh admin.',
                        'updated_at' => now(),
                    ]);
            }
        });

        $msg = match ($data['status']) {
            'rejected' => 'Pendaftaran akun telah ditolak.',
            'suspended' => 'Akun berhasil dibekukan oleh admin.',
            default => 'Status akun dan verifikasi telah diperbarui.',
        };

        return back()->with('success', $msg);
    }

    public function updateReportStatus(Request $request, int $reportId)
    {
        $data = $request->validate([
            'status' => 'required|in:open,resolved,dismissed',
            'admin_note' => 'nullable|string|max:255',
        ]);

        if (Schema::hasTable('user_reports')) {
            DB::table('user_reports')
                ->where('id', $reportId)
                ->update([
                    'status' => $data['status'],
                    'admin_note' => $data['admin_note'] ?? null,
                    'updated_at' => now(),
                ]);
        }

        return back()->with('success', 'Status laporan customer diperbarui.');
    }

    public function storePromotion(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:120',
            'badge_text' => 'nullable|string|max:40',
            'description' => 'required|string|max:255',
        ]);

        if (Schema::hasTable('promotions')) {
            DB::table('promotions')->insert([
                'title' => $data['title'],
                'badge_text' => $data['badge_text'] ?? null,
                'description' => $data['description'],
                'is_active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        return back()->with('success', 'Promo beranda berhasil ditambahkan.');
    }

    public function togglePromotion(int $id)
    {
        if (Schema::hasTable('promotions')) {
            $promo = DB::table('promotions')->where('id', $id)->first();
            if ($promo) {
                DB::table('promotions')->where('id', $id)->update([
                    'is_active' => $promo->is_active ? 0 : 1,
                    'updated_at' => now(),
                ]);
            }
        }

        return back()->with('success', 'Status promo diperbarui.');
    }
}