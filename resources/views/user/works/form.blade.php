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

                        <select name="category" required>
                            <option value="">-- Pilih Kategori --</option>
                            <option value="Cerpen">Cerpen</option>
                            <option value="Puisi">Puisi</option>
                            <option value="Artikel">Artikel</option>
                            <option value="Esai">Esai</option>
                            <option value="Opini">Opini</option>
                        </select>

                        @error('category')
                        <small class="error">{{ $message }}</small>
                        @enderror
                    </div>

                    <div>
                        <label>Genre</label>

                        <select name="genre" required>
                            <option value="">-- Pilih Genre --</option>
                            <option value="Fiksi">Fiksi</option>
                            <option value="Non Fiksi">Non Fiksi</option>
                            <option value="Persahabatan">Persahabatan</option>
                            <option value="Kehidupan">Kehidupan</option>
                            <option value="Pendidikan">Pendidikan</option>
                        </select>

                        @error('genre')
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
                        {{ isset($work) ? 'Simpan Perubahan' : 'Tambah Karya' }}
                    </button>

                </div>

            </form>

        </section>

    </main>

</div>

@endsection