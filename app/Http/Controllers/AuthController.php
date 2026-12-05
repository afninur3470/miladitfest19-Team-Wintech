<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials =$request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if (Auth::attempt($credentials,$request->boolean('remember'))) {
            $request->session()->regenerate();$user = Auth::user();

            // Tolak login jika akun mitra/kurir belum diverifikasi atau sedang nonaktif
            if ($user->status !== 'active') {
                Auth::logout();
                return back()->withErrors([
                    'email' => 'Akun Anda masih berstatus "' . $user->status . '". Menunggu verifikasi Admin.',
                ]);
            }

            return match ($user->role) {
                'admin' => redirect()->route('admin.dashboard'),
                'mitra' => redirect()->route('mitra.dashboard'),
                'kurir' => redirect()->route('kurir.dashboard'),
                default => redirect()->route('customer.dashboard'),
            };
        }

        return back()->withErrors([
            'email' => 'Email atau kata sandi salah.',
        ])->onlyInput('email');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $rules = [
            'role' => 'required|in:customer,mitra,kurir',
            'name' => 'required|string|max:120',
            'email' => 'required|email|max:150|unique:users,email',
            'phone' => 'required|string|max:30',
            'password' => 'required|string|min:6|confirmed',
        ];

        // Validasi tambahan khusus pendaftaran Mitra Toko
        if ($request->input('role') === 'mitra') {
            $rules = array_merge($rules, [
                'store_name' => 'required|string|max:150',
                'store_address' => 'required|string|max:500',
                'landmark' => 'required|string|max:255',
                'operating_hours' => 'required|string|max:100',
                'payout_account' => 'required|string|max:150',
                'latitude' => 'required|numeric|between:-90,90',
                'longitude' => 'required|numeric|between:-180,180',
                'ktp_photo' => 'required|image|max:5120',
                'store_photo' => 'required|image|max:5120',
                'selfie_ktp_photo' => 'required|image|max:5120',
            ]);
        }

        // Validasi tambahan khusus pendaftaran Mitra Kurir
        if ($request->input('role') === 'kurir') {
            $rules = array_merge($rules, [
                'nik' => 'required|string|size:16',
                'sim_number' => 'required|string|max:50',
                'vehicle_type' => 'required|in:Motor,Mobil',
                'vehicle_plate' => 'required|string|max:25',
                'emergency_contact' => 'required|string|max:30',
                'courier_address' => 'required|string|max:500',
                'courier_ktp_photo' => 'required|image|max:5120',
                'courier_sim_photo' => 'required|image|max:5120',
                'formal_photo' => 'required|image|max:10240',
                'courier_selfie_ktp' => 'required|image|max:5120',
                'courier_declaration' => 'accepted',
            ]);
        }

        $data = $request->validate($rules);

        $status = in_array($data['role'], ['mitra', 'kurir']) ? 'pending' : 'active';

        DB::transaction(function () use ($request,$data, $status) {$user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'],
                'password' => Hash::make($data['password']),
                'role' => $data['role'],
                'status' => $status,
            ]);

            if (DB::getSchemaBuilder()->hasTable('wallets')) {
                DB::table('wallets')->insert([
                    'user_id' => $user->id,
                    'balance' => 0,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            if ($data['role'] === 'mitra') {
                $ktpPath =$request->file('ktp_photo')->store('verifications/ktp', 'public');
                $storePath =$request->file('store_photo')->store('verifications/stores', 'public');
                $selfiePath =$request->file('selfie_ktp_photo')->store('verifications/selfie', 'public');

                $slugBase = Str::slug($data['store_name']) ?: 'mitra-toko';
                $slug =$slugBase . '-' . rand(100, 999);

                $storeColumns = DB::getSchemaBuilder()->getColumnListing('stores');
                $ownerKey = in_array('owner_id',$storeColumns) ? 'owner_id' : 'user_id';

                $storePayload = [
                    $ownerKey =>$user->id,
                    'name' => $data['store_name'],
                    'slug' => $slug,
                    'address' => $data['store_address'],
                    'latitude' => $data['latitude'],
                    'longitude' => $data['longitude'],
                    'landmark' => $data['landmark'],
                    'operating_hours' => $data['operating_hours'],
                    'payout_account' => $data['payout_account'],
                    'ktp_photo_path' => $ktpPath,
                    'store_photo_path' => $storePath,
                    'selfie_ktp_photo' => $selfiePath,
                    'verification_status' => 'pending',
                    'is_open' => 0,
                    'rating' => 5.00,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];

                $filteredStorePayload = array_intersect_key($storePayload, array_flip($storeColumns));
                $storeId = DB::table('stores')->insertGetId($filteredStorePayload);

                // Buat tarif cetak awal bawaan untuk toko baru
                if (DB::getSchemaBuilder()->hasTable('print_pricings')) {
                    DB::table('print_pricings')->insert([
                        [
                            'store_id' => $storeId,
                            'paper_size' => 'A4',
                            'color_mode' => 'bw',
                            'print_side' => 'single',
                            'price_per_page' => 500,
                            'express_extra_fee' => 2000,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ],
                        [
                            'store_id' => $storeId,
                            'paper_size' => 'A4',
                            'color_mode' => 'color',
                            'print_side' => 'single',
                            'price_per_page' => 1500,
                            'express_extra_fee' => 2000,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ],
                    ]);
                }
            }

            if ($data['role'] === 'kurir') {
                $ktpPath =$request->file('courier_ktp_photo')->store('verifications/kurir/ktp', 'public');
                $simPath =$request->file('courier_sim_photo')->store('verifications/kurir/sim', 'public');
                $formalPath =$request->file('formal_photo')->store('verifications/kurir/formal', 'public');
                $selfiePath =$request->file('courier_selfie_ktp')->store('verifications/kurir/selfie', 'public');

                if (DB::getSchemaBuilder()->hasTable('courier_verifications')) {
                    $courierColumns = DB::getSchemaBuilder()->getColumnListing('courier_verifications');
                    $plateUpper = strtoupper($data['vehicle_plate']);

                    $courierPayload = [
                        'user_id' => $user->id,
                        'nik' => $data['nik'],
                        'sim_number' => $data['sim_number'],
                        'vehicle_type' => $data['vehicle_type'],
                        'vehicle_plate' => $plateUpper,
                        'plate_number' => $plateUpper,
                        'emergency_contact' => $data['emergency_contact'],
                        'address' => $data['courier_address'],
                        'ktp_photo_path' => $ktpPath,
                        'ktp_photo' => $ktpPath,
                        'sim_photo_path' => $simPath,
                        'sim_photo' => $simPath,
                        'formal_photo_path' => $formalPath,
                        'formal_photo' => $formalPath,
                        'selfie_ktp_photo_path' => $selfiePath,
                        'selfie_ktp_photo' => $selfiePath,
                        'verification_status' => 'pending',
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];

                    $filteredCourierPayload = array_intersect_key($courierPayload, array_flip($courierColumns));
                    DB::table('courier_verifications')->insert($filteredCourierPayload);
                }
            }
        });

        if ($status === 'pending') {
            return redirect()->route('login')->with(
                'success',
                'Pendaftaran berhasil! Dokumen dan data verifikasi Anda sedang diperiksa Admin.'
            );
        }

        $user = User::where('email',$data['email'])->first();
        Auth::login($user);$request->session()->regenerate();

        return redirect()->route('customer.dashboard')->with('success', 'Akun berhasil dibuat. Selamat datang di KitaPrint Express!');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();$request->session()->regenerateToken();

        return redirect()->route('landing');
    }
}