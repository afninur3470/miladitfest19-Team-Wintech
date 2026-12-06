<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AdminController extends Controller
{
    private function storeOwnerColumn(): string
    {
        if (!Schema::hasTable('stores')) {
            return 'user_id';
        }

        if (Schema::hasColumn('stores', 'user_id')) {
            return 'user_id';
        }

        if (Schema::hasColumn('stores', 'owner_id')) {
            return 'owner_id';
        }

        return 'user_id';
    }

    public function dashboard()
    {
        $users = Schema::hasTable('users')
            ? DB::table('users')->orderByDesc('id')->get()
            : collect();

        $ownerCol =$this->storeOwnerColumn();

        $stores = collect();
        if (Schema::hasTable('stores')) {
            $query = DB::table('stores');

            if (Schema::hasTable('users') && Schema::hasColumn('stores', $ownerCol)) {
                $query->leftJoin('users', "stores.{$ownerCol}", '=', 'users.id')
                    ->select(
                        'stores.*',
                        DB::raw("stores.{$ownerCol} as owner_key"),
                        'users.name as owner_name',
                        'users.email as owner_email',
                        'users.phone as owner_phone',
                        'users.status as owner_status',
                        'users.role as owner_role'
                    );
            } else {
                $query->select('stores.*', DB::raw("stores.{$ownerCol} as owner_key"));
            }

            $stores =$query->orderByDesc('stores.id')->get();
        }

        $courierVerifications = collect();
        if (Schema::hasTable('courier_verifications')) {
            $queryCourier = DB::table('courier_verifications');
            if (Schema::hasTable('users') && Schema::hasColumn('courier_verifications', 'user_id')) {
                $queryCourier->leftJoin('users', 'courier_verifications.user_id', '=', 'users.id')
                    ->select(
                        'courier_verifications.*',
                        'users.name as courier_name',
                        'users.email as courier_email',
                        'users.phone as courier_phone',
                        'users.status as courier_status'
                    );
            }
            $courierVerifications =$queryCourier->orderByDesc('id')->get();
        }

        $promotions = Schema::hasTable('promotions')
            ? DB::table('promotions')->orderByDesc('id')->get()
            : collect();

        $orders = Schema::hasTable('orders')
            ? DB::table('orders')
                ->leftJoin('users as customers', 'orders.customer_id', '=', 'customers.id')
                ->leftJoin('stores', 'orders.store_id', '=', 'stores.id')
                ->select('orders.*', 'customers.name as customer_name', 'stores.name as store_name')
                ->orderByDesc('orders.id')
                ->get()
            : collect();

        $reports = collect();
        if (Schema::hasTable('user_reports')) {
            $reports = DB::table('user_reports')
                ->leftJoin('users as reporters', 'user_reports.reporter_id', '=', 'reporters.id')
                ->leftJoin('users as reported_users', 'user_reports.reported_user_id', '=', 'reported_users.id')
                ->leftJoin('orders', 'user_reports.order_id', '=', 'orders.id')
                ->select(
                    'user_reports.*',
                    'reporters.name as reporter_name',
                    'reported_users.name as reported_name',
                    'reported_users.role as reported_role_db',
                    'reported_users.status as reported_status',
                    'orders.order_code'
                )
                ->orderByDesc('user_reports.id')
                ->get();
        } elseif (Schema::hasTable('complaints')) {
            $reports = DB::table('complaints')
                ->leftJoin('users as reporters', 'complaints.reporter_id', '=', 'reporters.id')
                ->leftJoin('orders', 'complaints.order_id', '=', 'orders.id')
                ->select(
                    'complaints.*',
                    'reporters.name as reporter_name',
                    'orders.order_code'
                )
                ->orderByDesc('complaints.id')
                ->get();
        }

        $stats = [
            'total_users' => $users->count(),
            'total_stores' => $stores->count(),
            'total_orders' => $orders->count(),
            'total_revenue' => $orders->whereNotIn('status', ['cancelled', 'rejected'])->sum('total_amount'),
            'open_reports' => $reports->whereIn('status', ['open', 'investigating', 'pending'])->count(),
        ];

        return view('dashboards.admin', compact(
            'stats',
            'users',
            'stores',
            'courierVerifications',
            'promotions',
            'orders',
            'reports'
        ));
    }

    public function updateUserStatus(Request $request, int$userId)
    {
        $data =$request->validate([
            'status' => 'required|in:active,pending,suspended,rejected',
            'rejection_note' => 'nullable|string|max:500',
        ]);

        if (!Schema::hasTable('users')) {
            return back()->withErrors(['admin' => 'Tabel users tidak ditemukan.']);
        }

        $user = DB::table('users')->where('id',$userId)->first();
        if (!$user) {
            return back()->withErrors(['admin' => 'Pengguna tidak ditemukan.']);
        }

        DB::table('users')->where('id', $userId)->update([
            'status' => $data['status'],
            'updated_at' => now(),
        ]);

        $ownerCol =$this->storeOwnerColumn();
        if (Schema::hasTable('stores') && Schema::hasColumn('stores', $ownerCol)) {$storeUpdate = ['updated_at' => now()];

            if (Schema::hasColumn('stores', 'verification_status')) {
                $storeUpdate['verification_status'] = match ($data['status']) {
                    'active' => 'approved',
                    'rejected' => 'rejected',
                    default => 'pending',
                };
            }
            if (Schema::hasColumn('stores', 'is_verified')) {
                $storeUpdate['is_verified'] =$data['status'] === 'active' ? 1 : 0;
            }
            if (Schema::hasColumn('stores', 'status')) {
                $storeUpdate['status'] = match ($data['status']) {
                    'active' => 'active',
                    'rejected' => 'rejected',
                    default => 'pending',
                };
            }
            if (Schema::hasColumn('stores', 'is_open') && $data['status'] !== 'active') {$storeUpdate['is_open'] = 0;
            }

            DB::table('stores')->where($ownerCol, $userId)->update($storeUpdate);
        }

        if (Schema::hasTable('courier_verifications') && Schema::hasColumn('courier_verifications', 'user_id')) {
            $courierUpdate = ['updated_at' => now()];
            if (Schema::hasColumn('courier_verifications', 'verification_status')) {
                $courierUpdate['verification_status'] = match ($data['status']) {
                    'active' => 'approved',
                    'rejected' => 'rejected',
                    default => 'pending',
                };
            }
            if ($data['status'] === 'active' && Schema::hasColumn('courier_verifications', 'verified_at')) {$courierUpdate['verified_at'] = now();
            }
            DB::table('courier_verifications')->where('user_id', $userId)->update($courierUpdate);
        }

        $labelKeputusan =$data['status'] === 'active'
            ? 'DIVERVIFIKASI (Aktif)'
            : ($data['status'] === 'rejected' ? 'DITOLAK' : strtoupper($data['status']));

        return back()->with('success', "Keputusan untuk {$user->name}: {$labelKeputusan}.");
    }

    public function storePromotion(Request $request)
    {
        $data =$request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string|max:1000',
            'badge_text' => 'nullable|string|max:50',
            'is_active' => 'nullable',
        ]);

        if (!Schema::hasTable('promotions')) {
            return back()->withErrors(['admin' => 'Tabel promotions tidak ditemukan.']);
        }

        $payload = [
            'title' => $data['title'],
            'description' => $data['description'],
            'updated_at' => now(),
            'created_at' => now(),
        ];

        if (Schema::hasColumn('promotions', 'badge_text')) {
            $payload['badge_text'] =$data['badge_text'] ?: 'PROMO';
        }
        if (Schema::hasColumn('promotions', 'is_active')) {
            $payload['is_active'] =$request->boolean('is_active', true) ? 1 : 0;
        }
        if (Schema::hasColumn('promotions', 'starts_at')) {
            $payload['starts_at'] = now();
        }
        if (Schema::hasColumn('promotions', 'ends_at')) {
            $payload['ends_at'] = now()->addMonth();
        }

        DB::table('promotions')->insert($payload);

        return back()->with('success', 'Promo baru berhasil ditambahkan dan tampil di halaman utama.');
    }

    public function togglePromotion(int $promoId)
    {
        if (!Schema::hasTable('promotions') || !Schema::hasColumn('promotions', 'is_active')) {
            return back()->withErrors(['admin' => 'Kolom status promo tidak tersedia.']);
        }

        $promo = DB::table('promotions')->where('id',$promoId)->first();
        if (!$promo) {
            return back()->withErrors(['admin' => 'Data promo tidak ditemukan.']);
        }

        DB::table('promotions')->where('id', $promoId)->update([
            'is_active' => ((int) $promo->is_active === 1) ? 0 : 1,
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Status aktif/nonaktif promo berhasil diperbarui.');
    }
}