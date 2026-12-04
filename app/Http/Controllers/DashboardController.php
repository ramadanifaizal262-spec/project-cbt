<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\ReadingHistory;
use App\Models\Work;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function user(Request $request)
    {
        $userId = Auth::id();

        $totalWorks = Work::where('user_id', $userId)->count();

        $latestWorks = Work::with(['category', 'genre'])
            ->where('user_id', $userId)
            ->when($request->search, function ($query, $search) {
                $query->where('title', 'like', "%{$search}%");
            })
            ->when($request->category, function ($query, $category) {
                $query->whereHas('category', fn ($q) => $q->where('name', $category));
            })
            ->when($request->genre, function ($query, $genre) {
                $query->whereHas('genre', fn ($q) => $q->where('name', $genre));
            })
            ->latest()
            ->get();

        $totalComments = Comment::where('user_id', $userId)->count();
        $totalReadingHistories = ReadingHistory::where('user_id', $userId)->count();

        // jumlah pembaca per karya milik user
        $reads = ReadingHistory::whereHas('work', function ($query) use ($userId) {
                $query->where('user_id', $userId);
            })
            ->select('work_id', DB::raw('COUNT(*) as total'))
            ->groupBy('work_id')
            ->with('work:id,title')
            ->get();

        //  label (judul karya) dan data (jumlah pembaca)
        $chartLabels = $reads->map(fn ($item) => $item->work->title ?? 'Tanpa Judul')->values();
        $chartData = $reads->map(fn ($item) => $item->total)->values();

        //  tampilkan placeholder
        if ($chartData->isEmpty()) {
            $chartLabels = collect(['Belum ada data']);
            $chartData = collect([1]);
        }

        return view('user.dashboard', compact(
            'totalWorks',
            'latestWorks',
            'totalComments',
            'totalReadingHistories',
            'chartLabels',
            'chartData'
        ));
    }
}
