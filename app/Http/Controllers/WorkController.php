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
            ->when($request->category, function ($query, $category) {
                $query->whereHas('category', fn ($q) => $q->where('name', $category)); 
            })
            ->when($request->genre, function ($query, $genre) {
                $query->whereHas('genre', fn ($q) => $q->where('name', $genre));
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
            ->withQueryString(); // untuk mempertahankan query string saat melakukan pagination

        return view('user.works.index', compact('works'));
    }

    // Menampilkan form tambah karya
    public function create()
    {
        return view('user.works.form');
    }

    // Menyimpan karya baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|in:Cerpen,Puisi,Artikel,Esai,Opini',
            'genre' => 'required|string|in:Fiksi,Non Fiksi,Persahabatan,Kehidupan,Pendidikan',
            'content' => 'required|string',
        ]);

        $category = Category::firstOrCreate(['name' => $validated['category']]); 
        $genre = Genre::firstOrCreate(['name' => $validated['genre']]);

        Work::create([
            'title' => $validated['title'],
            'category_id' => $category->id,
            'genre_id' => $genre->id,
            'content' => $validated['content'],
            'user_id' => Auth::id(),
        ]);

        return redirect()
            ->route('works.index')
            ->with('success', 'Karya berhasil ditambahkan.');
    }

    // Menampilkan detail karya
    public function show(Work $work)
    {
        // Ditambahkan: muat komentar beserta user-nya
        $work->load(['user', 'category', 'genre', 'comments' => fn($q) => $q->with('user')->latest()]);
        $work->loadCount('likes'); // Fitur like: hitung jumlah like

        // Ditambahkan: catat/perbarui riwayat baca user
        ReadingHistory::updateOrCreate( // Jika sudah ada riwayat baca untuk karya ini, perbarui timestamp-nya; jika belum, buat baru
            ['user_id' => Auth::id(), 'work_id' => $work->id],
            ['read_at' => now()]
        );

        // Fitur like: cek apakah user sudah like karya ini
        $isLiked = $work->likes()->where('user_id', Auth::id())->exists();

        return view('user.works.show', compact('work', 'isLiked'));
    }

    // Menampilkan form edit karya
    public function edit(Work $work)
    {
        abort_unless($work->user_id === Auth::id(), 403); 

        return view('user.works.form', compact('work'));
    }

    // Memperbarui karya
    public function update(Request $request, Work $work)
    {
        abort_unless($work->user_id === Auth::id(), 403); // untuk memastikan user yang mengedit adalah pemilik karya

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|in:Cerpen,Puisi,Artikel,Esai,Opini',
            'genre' => 'required|string|in:Fiksi,Non Fiksi,Persahabatan,Kehidupan,Pendidikan',
            'content' => 'required|string',
        ]);

        $category = Category::firstOrCreate(['name' => $validated['category']]); // firstOrCreate untuk memastikan kategori dan genre ada di database,
        $genre = Genre::firstOrCreate(['name' => $validated['genre']]);

        $work->update([
            'title' => $validated['title'],
            'category_id' => $category->id,
            'genre_id' => $genre->id,
            'content' => $validated['content'],
        ]);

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
    // Unduh satu karya sebagai PDF
    public function downloadPdf(Work $work)
    {
        $work->load(['user', 'category', 'genre']);

        $pdf = Pdf::loadView('user.works.pdf', compact('work'))
            ->setPaper('a4', 'portrait');

        return $pdf->download('karya-' . $work->id . '.pdf');
    }

    // Fitur like: tambah like jika belum ada, hapus like jika sudah ada
    public function toggleLike(Work $work)
    {
        $like = $work->likes()->where('user_id', Auth::id())->first();

        if ($like) {
            $like->delete();
        } else {
            $work->likes()->create(['user_id' => Auth::id()]);
        }

        return back();
    }
}