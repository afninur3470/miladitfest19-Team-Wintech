<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class LandingController extends Controller
{
    public function index()
    {
        $stores = collect();

        if (Schema::hasTable('stores')) {
            $query = DB::table('stores');

            if (Schema::hasColumn('stores', 'is_open')) {
                $query->orderByDesc('is_open');
            }

            if (Schema::hasColumn('stores', 'rating')) {
                $query->orderByDesc('rating');
            }

            $stores = $query->orderByDesc('id')->get();
        }

        return view('landing', compact('stores'));
    }
}