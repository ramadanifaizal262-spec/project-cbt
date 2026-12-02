<?php

namespace App\Http\Controllers;

use App\Exports\WorksExport;
use App\Models\Work;
use Illuminate\Http\Request;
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
            ->withQueryString();

        return view('admin.works.index', compact('works'));
    }

    // Menampilkan detail karya
    public function show(Work $work)
    {
        // Ditambahkan: muat komentar untuk ditampilkan di detail admin
        $work->load(['user', 'category', 'genre', 'comments' => fn($q) => $q->with('user')->latest()]);

        return view('admin.works.show', compact('work'));
    }

    // Export seluruh data karya ke Excel
    public function export()
    {
        return Excel::download(new WorksExport, 'data-karya.xlsx');
    }

}