{{-- Ditambahkan: halaman riwayat baca user --}}
@extends('layouts.app')

@section('title', 'Riwayat Baca')

@section('content')

<div class="app-shell">

    @include('partials.sidebar')

    <main class="main-area">

        <header class="page-header">
            <div>
                <h1>Riwayat Baca</h1>
                <p>Daftar karya yang pernah kamu baca.</p>
            </div>
        </header>

        <section class="content-card">
            <div class="card-heading">
                <div>
                    <h2>Aktivitas Membaca</h2>
                    <p>Karya yang terakhir kamu buka, diurutkan dari yang terbaru.</p>
                </div>
            </div>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Judul Karya</th>
                            <th>Penulis</th>
                            <th>Kategori</th>
                            <th>Terakhir Dibaca</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($histories as $history)
                            <tr>
                                <td>{{ $histories->firstItem() + $loop->index }}</td> {{-- untuk no urut --}}
                                <td>{{ $history->work->title ?? 'Karya tidak tersedia' }}</td>
                                <td>{{ $history->work->user->name ?? '-' }}</td>
                                <td>{{ $history->work->category->name ?? '-' }}</td>
                                <td>{{ $history->read_at?->translatedFormat('d F Y, H:i') ?? '-' }}</td>
                                <td>
                                    @if($history->work)
                                        <div class="action-buttons">
                                            <a href="{{ route('works.show', $history->work) }}">Baca lagi</a>
                                        </div>
                                    @else
                                        <span class="muted">-</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="empty">Belum ada riwayat baca. Mulai jelajahi karya di daftar karya.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($histories->hasPages())
                <div class="pagination-wrap">
                    {{ $histories->links() }}
                </div>
            @endif
        </section>

    </main>

</div>

@endsection