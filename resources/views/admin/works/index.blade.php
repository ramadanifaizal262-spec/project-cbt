
@extends('layouts.app')

@section('title', 'Daftar Karya Admin')

@section('content')

<div class="app-shell">

    @include('partials.admin-sidebar')

    <main class="main-area">

        <header class="page-header">

            <div>
                <h1>Daftar Karya</h1>
                <p>Seluruh karya yang telah dibuat oleh pengguna.</p>
            </div>

            <div class="header-action">
                <a href="{{ route('admin.works.export') }}" class="btn-primary">Unduh Excel</a>
            </div>

        </header>
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <section class="content-card">

            <div class="card-heading">
                <div>
                    <h2>Data Seluruh Karya</h2>
                    <p>Informasi karya tulis siswa.</p>
                </div>
            </div>

            <form method="GET" class="filter-form">

                <input type="text"
                       name="search"
                       placeholder="Cari judul atau nama penulis..."
                       value="{{ request('search') }}">

                <button type="submit" class="btn-primary">
                    Cari
                </button>

            </form>

            <div class="table-wrapper">

                <table>

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Judul Karya</th>
                            <th>Penulis</th>
                            <th>Kategori</th>
                            <th>Genre</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($works as $work)

                            <tr>

                                <td>{{ $works->firstItem() + $loop->index }}</td>

                                <td>{{ $work->title }}</td>

                                <td>{{ $work->user->name ?? '-' }}</td>

                                <td>{{ $work->category->name ?? '-' }}</td>

                                <td>{{ $work->genre->name ?? '-' }}</td>

                                <td>{{ $work->created_at->format('d/m/Y') }}</td>

                                <td>
                                    <a href="{{ route('admin.works.show', $work->id) }}">
                                        Detail
                                    </a>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="7" class="empty">
                                    Belum ada data karya.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            {{ $works->links() }}

        </section>

    </main>

</div>

@endsection

