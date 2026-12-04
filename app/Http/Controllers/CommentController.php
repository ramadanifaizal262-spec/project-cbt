<?php

namespace App\Http\Controllers;

// Ditambahkan: controller untuk fitur komentar karya

use App\Models\Comment;
use App\Models\Work;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    // Ditambahkan: menyimpan komentar (user dan admin)
    public function store(Request $request, Work $work)
    {
        $validated = $request->validate([
            'comment' => 'required|string|max:1000',
        ]);

        $work->comments()->create([
            'user_id' => Auth::id(),
            'comment' => $validated['comment'],
        ]);

        return back()->with('success', 'Komentar berhasil dikirim.');
    }

    // Hapus komentar: pemilik komentar atau admin
    public function destroy(Comment $comment)
    {
        $isOwner = Auth::id() === $comment->user_id; // Memeriksa apakah pengguna yang login adalah pemilik komentar
        $isAdmin = Auth::user()?->role === 'admin';

        abort_unless($isOwner || $isAdmin, 403);

        $comment->delete();

        return back()->with('success', 'Komentar berhasil dihapus.');
    }
}