
@extends('layouts.app')

@section('title', 'Daftar Karya')

@section('content')

<div class="app-shell">

    @include('partials.sidebar')

    <main class="main-area">

        <header class="page-header">
            <div>
                <h1>Daftar Karya</h1>
                <p>Lihat berbagai karya tulis siswa Wikrama.</p>
            </div>

            <a href="{{ route('works.create') }}" class="btn-primary">
                + Buat Karya
            </a>
        </header>
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <section class="content-card">

            <div class="card-heading">
                <div>
                    <h2>Semua Karya</h2>
                    <p>Temukan inspirasi dari karya siswa lainnya.</p>
                </div>
            </div>

            <form method="GET" class="filter-form">

                <input type="text"
                       name="search"
                       placeholder="Cari judul karya..."
                       value="{{ request('search') }}">

                <select name="category_id">
                    <option value="">Semua Kategori</option>

                    @foreach($categories as $category)
                        <option value="{{ $category->id }}"
                            @selected(request('category_id') == $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>

                <select name="genre_id">
                    <option value="">Semua Genre</option>

                    @foreach($genres as $genre)
                        <option value="{{ $genre->id }}"
                            @selected(request('genre_id') == $genre->id)>
                            {{ $genre->name }}
                        </option>
                    @endforeach
                </select>

                <select name="sort">
                    <option value="terbaru">Terbaru</option>
                    <option value="terlama" @selected(request('sort') == 'terlama')>
                        Terlama
                    </option>
                    <option value="az" @selected(request('sort') == 'az')>
                        A - Z
                    </option>
                    <option value="za" @selected(request('sort') == 'za')>
                        Z - A
                    </option>
                </select>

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
                                    <div class="action-buttons">

                                        <a href="{{ route('works.show', $work->id) }}">
                                            Detail
                                        </a>

                                        <a href="{{ route('works.download', $work->id) }}">
                                            Unduh PDF
                                        </a>

                                        @if($work->user_id == auth()->id())

                                            <a href="{{ route('works.edit', $work->id) }}">
                                                Edit
                                            </a>

                                            <form action="{{ route('works.destroy', $work->id) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Yakin ingin menghapus karya ini?')">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit">Hapus</button>

                                            </form>

                                        @endif

                                    </div>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="7" class="empty">
                                    Tidak ada karya yang ditemukan.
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

