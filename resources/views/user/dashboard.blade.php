
@extends('layouts.app')

@section('title', 'Dashboard User')

@section('content')

<div class="app-shell">

    @include('partials.sidebar')

    <main class="main-area">

        <header class="page-header">
            <div>
                <h1>Dashboard</h1>
                <p>
                    Selamat datang, {{ auth()->user()->name }}.
                    Mari terus berkarya!
                </p>
            </div>

            <span class="status">Akun Aktif</span>
        </header>
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <section class="stat-grid">

            <div class="stat-card">
                <span>Total Karya Saya</span>
                <h2>{{ $totalWorks }}</h2>
            </div>

            <div class="stat-card">
                <span>Karya Terbaru</span>
                <h2>{{ $latestWorks->count() }}</h2>
            </div>

            <div class="stat-card">
                <span>Total Komentar</span>
                <h2>{{ $totalComments }}</h2>
            </div>

            <div class="stat-card">
                <span>Riwayat Baca</span>
                <h2>{{ $totalReadingHistories }}</h2>
            </div>

        </section>

        <section class="content-card">

            <div class="card-heading">
                <div>
                    <h2>Karya Terbaru Saya</h2>
                    <p>Karya tulis yang terakhir kamu buat.</p>
                </div>

                <a href="{{ route('works.create') }}"
                   class="btn-primary">
                    + Buat Karya
                </a>
            </div>

            <div class="table-wrapper">

                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Judul Karya</th>
                            <th>Kategori</th>
                            <th>Genre</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($latestWorks as $work)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $work->title }}</td>
                                <td>{{ $work->category->name ?? '-' }}</td>
                                <td>{{ $work->genre->name ?? '-' }}</td>
                                <td>{{ $work->created_at->format('d/m/Y') }}</td>
                                <td>
                                    <a href="{{ route('works.show', $work->id) }}">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="empty">
                                    Kamu belum memiliki karya.
                                </td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>

            </div>

            <div class="card-footer">
                <a href="{{ route('works.index') }}" class="btn-outline">
                    Lihat Semua Karya
                </a>
            </div>

        </section>

    </main>

</div>

@endsection

