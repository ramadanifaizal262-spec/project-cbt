<?php

namespace App\Http\Controllers;

use App\Models\Work;
use App\Models\User;
use App\Models\Category;
use App\Models\Genre;

class AdminController extends Controller
{
    public function index()
    {
        $totalWorks = Work::count();

        $totalUsers = User::where('role', 'user')->count();

        $totalCategories = Category::count();

        $totalGenres = Genre::count();

        $works = Work::with(['user', 'category'])
            ->latest()
            ->take(5) 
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
