<?php

namespace App\Http\Controllers;

use App\Models\Work;

class HomeController extends Controller
{
    // untuk menampilkan halaman utama dengan daftar karya
    public function index()
    {
        $works = Work::with(['category', 'user'])
            ->withCount('likes') // Fitur like: hitung jumlah like tiap karya
            ->latest()
            ->paginate(8);

        // Fitur populer: ambil 3 karya dengan like terbanyak
        $popularWorks = Work::with(['category', 'user'])
            ->withCount('likes')
            ->having('likes_count', '>', 0)
            ->orderByDesc('likes_count')
            ->take(3)
            ->get();

        return view('home', compact('works', 'popularWorks'));
    }
}