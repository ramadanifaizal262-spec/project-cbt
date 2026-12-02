<?php

namespace App\Http\Controllers;

use App\Models\Work;
use App\Models\Comment;
use App\Models\ReadingHistory;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function user()
    {
        $userId = Auth::id();

        $totalWorks = Work::where('user_id', $userId)->count();

        $latestWorks = Work::with(['category', 'genre'])
            ->where('user_id', $userId)
            ->latest()
            ->take(5)
            ->get();

        $totalComments = Comment::where('user_id', $userId)->count();

        $totalReadingHistories = ReadingHistory::where('user_id', $userId)->count();

        return view('user.dashboard', compact(
            'totalWorks',
            'latestWorks',
            'totalComments',
            'totalReadingHistories'
        ));
    }
}
