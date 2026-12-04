<?php

namespace App\Http\Controllers;

use App\Models\Work;
use App\Models\User;
class AdminController extends Controller
{
    public function index()
    {
        $totalWorks = Work::count();

        $totalUsers = User::where('role', 'user')->count();

        $totalCategories = Work::whereNotNull('category_id')
            ->distinct()
            ->count('category_id');

        $totalGenres = Work::whereNotNull('genre_id')
            ->distinct() // untuk menghitung jumlah genre
            ->count('genre_id');

        $works = Work::with(['user', 'category'])
            ->latest() //untuk menampilkan karya terbaru
            ->get();

        return view('admin.dashboard', compact(
            'totalWorks',
            'totalUsers',
            'totalCategories',
            'totalGenres',
            'works'
        ));
    }
}
