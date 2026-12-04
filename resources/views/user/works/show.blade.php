@extends('layouts.app')

@section('title', $work->title . ' - Wikrama Literasi')

@section('content')

<div class="app-shell">

    @include('partials.sidebar')

    <main class="main-area">

        <header class="page-header">
            <div>
                <p class="eyebrow">DETAIL KARYA</p>
                <h1>{{ $work->title }}</h1>
                <p class="muted">
                    Oleh {{ $work->user->name ?? '-' }} · {{ $work->category->name ?? '-' }} · {{ $work->genre->name ?? '-' }}
                </p>
            </div>

            <div class="header-actions">
                <a href="{{ route('works.index') }}" class="btn-outline">← Kembali</a>
                <a href="{{ route('works.download', $work) }}" class="btn-outline">Unduh PDF</a>
                @if($work->user_id === auth()->id())
                    <a href="{{ route('works.edit', $work) }}" class="btn-primary">Edit Karya</a>
                @endif
            </div>
        </header>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <section class="content-card">
            <div class="work-meta">
                <span class="work-category">{{ $work->category->name ?? '-' }}</span>
                <span class="work-genre">{{ $work->genre->name ?? '-' }}</span>
                <span class="work-date">{{ $work->created_at->translatedFormat('d F Y') }}</span>

                {{-- Fitur like: --}}
                <form action="{{ route('works.like', $work) }}" method="POST" style="display:inline;">
                    @csrf
                    <button type="submit" class="btn-outline">
                        {{ $isLiked ? 'Batal Suka' : 'Suka' }} ({{ $work->likes_count }})
                    </button>
                </form>
            </div>

            <div class="work-content">{{ $work->content }}</div>
        </section>

        {{-- Ditambahkan: section komentar karya --}}
        <section class="content-card" id="komentar">
            <div class="card-heading">
                <div>
                    <h2>Komentar</h2>
                    <p>{{ $work->comments->count() }} tanggapan untuk karya ini.</p>
                </div>
            </div>

            <form action="{{ route('works.comments.store', $work) }}" method="POST" class="comment-form">
                @csrf
                <label for="comment">Tulis komentar</label>
                <textarea id="comment" name="comment" rows="4" placeholder="Bagikan tanggapanmu tentang karya ini..." required>{{ old('comment') }}</textarea>
                @error('comment')
                    <small class="error">{{ $message }}</small>
                @enderror
                <div class="comment-form-actions">
                    <button type="submit" class="btn-primary">Kirim Komentar</button>
                </div>
            </form>

            <div class="comment-list">
                @forelse($work->comments as $comment)
                    <article class="comment-item">
                        <div class="comment-avatar">{{ strtoupper(substr($comment->user->name ?? 'U', 0, 1)) }}</div>
                        <div class="comment-body">
                            <div class="comment-head">
                                <div>
                                    <strong>{{ $comment->user->name ?? 'Pengguna' }}</strong>
                                    <span class="comment-date">{{ $comment->created_at->translatedFormat('d F Y, H:i') }}</span>
                                </div>
                                @if(auth()->id() === $comment->user_id || auth()->user()->role === 'admin')
                                    <form action="{{ route('comments.destroy', $comment) }}" method="POST" onsubmit="return confirm('Hapus komentar ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="comment-delete">Hapus</button>
                                    </form>
                                @endif
                            </div>
                            <p>{{ $comment->comment }}</p>
                        </div>
                    </article>
                @empty
                    <p class="comment-empty">Belum ada komentar. Jadilah yang pertama memberikan tanggapan.</p>
                @endforelse
            </div>
        </section>

    </main>

</div>

@endsection