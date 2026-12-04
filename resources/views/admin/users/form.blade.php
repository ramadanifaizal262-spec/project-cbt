@extends('layouts.app')

@section('title', 'Edit Akun')

@section('content')

<div class="app-shell">

    @include('partials.admin-sidebar')

    <main class="main-area">

        <header class="page-header">
            <div>
                <h1>Edit Akun</h1>
                <p>Perbarui data akun pengguna.</p>
            </div>

            <a href="{{ route('admin.users.index') }}" class="btn-outline">← Kembali</a>
        </header>

        <section class="content-card">
            <form action="{{ route('admin.users.update', $user) }}" method="POST">
                @csrf
                @method('PUT')

                <label>Nama</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required>
                @error('name') <small class="error">{{ $message }}</small> @enderror

                <label>Email</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" required>
                @error('email') <small class="error">{{ $message }}</small> @enderror

                <label>Password (kosongkan jika tidak diubah)</label>
                <input type="password" name="password">
                @error('password') <small class="error">{{ $message }}</small> @enderror

                <div class="form-actions">
                    <button type="submit" class="btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </section>

    </main>

</div>

@endsection
