<?php

namespace App\Http\Controllers;

use App\Models\Work;
use App\Models\Category;
use App\Models\Genre;
use App\Models\ReadingHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class WorkController extends Controller
{
    // Menampilkan daftar karya
    public function index(Request $request)
    {
        $works = Work::with(['category', 'genre', 'user'])
            ->when($request->search, function ($query, $search) {
                $query->where('title', 'like', "%{$search}%");
            })
            ->when($request->category_id, function ($query, $categoryId) {
                $query->where('category_id', $categoryId);
            })
            ->when($request->genre_id, function ($query, $genreId) {
                $query->where('genre_id', $genreId);
            })
            ->when($request->sort, function ($query, $sort) {
                return match ($sort) {
                    'terlama' => $query->oldest(),
                    'az' => $query->orderBy('title', 'asc'),
                    'za' => $query->orderBy('title', 'desc'),
                    default => $query->latest(),
                };
            }, function ($query) {
                $query->latest();
            })
            ->paginate(10)
            ->withQueryString();

        $categories = Category::orderBy('name')->get();
        $genres = Genre::orderBy('name')->get();

        return view('user.works.index', compact('works', 'categories', 'genres'));
    }

    // Menampilkan form tambah karya
    public function create()
    {
        $categories = Category::orderBy('name')->get();
        $genres = Genre::orderBy('name')->get();

        return view('user.works.form', compact('categories', 'genres'));
    }

    // Menyimpan karya baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'genre_id' => 'required|exists:genres,id',
            'content' => 'required|string',
        ]);

        $validated['user_id'] = Auth::id();

        Work::create($validated);

        return redirect()
            ->route('works.index')
            ->with('success', 'Karya berhasil ditambahkan.');
    }

    // Menampilkan detail karya
    public function show(Work $work)
    {
        // Ditambahkan: muat komentar beserta user-nya
        $work->load(['user', 'category', 'genre', 'comments' => fn($q) => $q->with('user')->latest()]);

        // Ditambahkan: catat/perbarui riwayat baca user
        ReadingHistory::updateOrCreate(
            ['user_id' => Auth::id(), 'work_id' => $work->id],
            ['read_at' => now()]
        );

        return view('user.works.show', compact('work'));
    }

    // Menampilkan form edit karya
    public function edit(Work $work)
    {
        abort_unless($work->user_id === Auth::id(), 403);

        $categories = Category::orderBy('name')->get();
        $genres = Genre::orderBy('name')->get();

        return view('user.works.form', compact('work', 'categories', 'genres'));
    }

    // Memperbarui karya
    public function update(Request $request, Work $work)
    {
        abort_unless($work->user_id === Auth::id(), 403);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'genre_id' => 'required|exists:genres,id',
            'content' => 'required|string',
        ]);

        $work->update($validated);

        return redirect()
            ->route('works.index')
            ->with('success', 'Karya berhasil diperbarui.');
    }

    // Menghapus karya
    public function destroy(Work $work)
    {
        abort_unless($work->user_id === Auth::id(), 403);

        $work->delete();

        return redirect()
            ->route('works.index')
            ->with('success', 'Karya berhasil dihapus.');
    }
    public function downloadPdf(Work $work)
{
    $work->load(['user', 'category', 'genre']);

    return Pdf::loadView('user.works.pdf', compact('work'))
        ->setPaper('a4', 'portrait')
        ->download('karya-' . $work->id . '.pdf');
}
}