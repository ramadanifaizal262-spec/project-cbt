<?php

namespace App\Http\Controllers;

use App\Exports\WorksExport;
use App\Models\Work;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

class AdminWorkController extends Controller
{
    // Menampilkan semua karya
    public function index(Request $request)
    {
        $works = Work::with(['user', 'category', 'genre'])
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                        ->orWhereHas('user', function ($user) use ($search) {
                            $user->where('name', 'like', "%{$search}%");
                        });
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString(); //untuk mempertahankan query string saat melakukan pagination masksud

        return view('admin.works.index', compact('works'));
    }

    // Menampilkan detail karya
    public function show(Work $work)
    {
        // Ditambahkan: muat komentar untuk ditampilkan di detail admin
        $work->load([
            'user',
            'category',
            'genre',
            'comments' => function ($q) {
                $q->with('user')->latest();
            }
        ]);
        $work->loadCount('likes'); // Fitur like: hitung jumlah like

        // Fitur like: cek apakah admin sudah like karya ini
        $isLiked = $work->likes()->where('user_id', Auth::id())->exists();

        return view('admin.works.show', compact('work', 'isLiked'));
    }

    // Export seluruh data karya ke Excel
    public function export()
    {
        return Excel::download(new WorksExport, 'data-karya.xlsx');
    }
}
