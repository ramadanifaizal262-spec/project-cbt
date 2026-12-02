<?php

namespace App\Http\Controllers;

// Ditambahkan: controller untuk fitur riwayat baca

use App\Models\ReadingHistory;
use Illuminate\Support\Facades\Auth;

class ReadingHistoryController extends Controller
{
    // Ditambahkan: halaman riwayat baca user
    public function index()
    {
        $histories = ReadingHistory::with(['work.category', 'work.user'])
            ->where('user_id', Auth::id())
            ->latest('read_at')
            ->paginate(15);

        return view('user.history.index', compact('histories'));
    }
}