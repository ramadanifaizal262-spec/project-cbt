@extends('layouts.app')

@section('title', isset($work) ? 'Edit Karya' : 'Buat Karya')

@section('content')

<div class="app-shell">

    @include('partials.sidebar')

    <main class="main-area">

        <header class="page-header">
            <div>
                <h1>{{ isset($work) ? 'Edit Karya' : 'Buat Karya' }}</h1>
                <p>Tuangkan ide dan kreativitasmu menjadi sebuah karya.</p>
            </div>
        </header>

        <section class="content-card form-card">

            <div class="card-heading">
                <div>
                    <h2>Informasi Karya</h2>
                    <p>Lengkapi informasi karya tulismu.</p>
                </div>
            </div>

            <form action="{{ isset($work) ? route('works.update', $work->id) : route('works.store') }}" method="POST"
                class="form-content">

                @csrf

                @if(isset($work))
                @method('PUT')
                @endif

                <label>Judul Karya</label>

                <input type="text" name="title" placeholder="Masukkan judul karya"
                    value="{{ old('title', $work->title ?? '') }}" required>

                @error('title')
                <small class="error">{{ $message }}</small>
                @enderror

                <div class="form-row">

                    <div>
                        <label>Kategori</label>

                        <select name="category_id" required>
                            <option value="">Pilih Kategori</option>

                            @foreach($categories as $category)
                            <option value="{{ $category->id }}" @selected(old('category_id', $work->category_id ?? '')
                                == $category->id)>
                                {{ $category->name }}
                            </option>
                            @endforeach
                        </select>

                        @error('category_id')
                        <small class="error">{{ $message }}</small>
                        @enderror
                    </div>

                    <div>
                        <label>Genre</label>

                        <select name="genre_id" required>
                            <option value="">Pilih Genre</option>

                            @foreach($genres as $genre)
                            <option value="{{ $genre->id }}" @selected(old('genre_id', $work->genre_id ?? '') ==
                                $genre->id)>
                                {{ $genre->name }}
                            </option>
                            @endforeach
                        </select>

                        @error('genre_id')
                        <small class="error">{{ $message }}</small>
                        @enderror
                    </div>

                </div>

                <label>Isi Karya</label>

                <textarea name="content" rows="15" placeholder="Mulai tulis karya kamu di sini..."
                    required>{{ old('content', $work->content ?? '') }}</textarea>

                @error('content')
                <small class="error">{{ $message }}</small>
                @enderror

                <div class="form-actions">

                    <a href="{{ route('works.index') }}" class="btn-outline">
                        Batal
                    </a>

                    <button type="submit" class="btn-primary">
                        {{ isset($work) ? 'Simpan Perubahan' : 'Publikasikan Karya' }}
                    </button>

                </div>

            </form>

        </section>

    </main>

</div>

@endsection