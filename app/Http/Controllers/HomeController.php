<?php

namespace App\Http\Controllers;

use App\Models\Work;

class HomeController extends Controller
{
    // untuk menampilkan halaman utama dengan daftar karya
    public function index()
    {
        $works = Work::with(['category', 'user'])
            ->latest()
            ->paginate(8);

        return view('home', compact('works'));
    }
}