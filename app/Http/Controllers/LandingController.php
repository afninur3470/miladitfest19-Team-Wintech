<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class LandingController extends Controller
{
    public function index()
    {
        $promotions = DB::table('promotions')->where('is_active', 1)->orderByDesc('id')->get();
        $stores = DB::table('stores')->orderByDesc('is_open')->orderByDesc('rating')->get();

        return view('landing', compact('promotions', 'stores'));
    }
}