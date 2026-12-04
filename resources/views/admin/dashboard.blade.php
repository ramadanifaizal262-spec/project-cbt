
@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')

<div class="app-shell">

    @include('partials.admin-sidebar')

    <main class="main-area">

        <header class="page-header">

            <div>
                <h1>Dashboard Admin</h1>
                <p>Selamat datang di halaman administrator Wikrama Literasi.</p>
            </div>

            <span class="status">Administrator</span>

        </header>
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <section class="stat-grid">

            <div class="stat-card">
                <span>Total Karya</span>
                <h2>{{ $totalWorks }}</h2>
            </div>

            <div class="stat-card">
                <span>Total Pengguna</span>
                <h2>{{ $totalUsers }}</h2>
            </div>

            <div class="stat-card">
                <span>Total Kategori</span>
                <h2>{{ $totalCategories }}</h2>
            </div>

            <div class="stat-card">
                <span>Total Genre</span>
                <h2>{{ $totalGenres }}</h2> 
            </div>

        </section>

        <section class="content-card">

            <div class="card-heading">

                <div>
                    <h2>Karya Terbaru</h2>
                    <p>Pantau karya yang telah dibuat oleh pengguna.</p>
                </div>

                <a href="{{ route('admin.works.index') }}"
                   class="btn-primary">
                    Lihat Semua
                </a>

            </div>

            <div class="table-wrapper">

                <table>

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Judul Karya</th>
                            <th>Penulis</th>
                            <th>Kategori</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($works as $work)

                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td>{{ $work->title }}</td>

                                <td>{{ $work->user->name ?? '-' }}</td>

                                <td>{{ $work->category->name ?? '-' }}</td>

                                <td>{{ $work->created_at->format('d/m/Y') }}</td>

                                <td>
                                    <a href="{{ route('admin.works.show', $work->id) }}">
                                        Detail
                                    </a>
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="6" class="empty">
                                    Belum ada karya.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </section>

    </main>

</div>

@endsection

