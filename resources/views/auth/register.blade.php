
@extends('layouts.app')

@section('title', 'Register')

@section('content')

<div class="auth-page">

    <a href="{{ route('home') }}" class="auth-back">
        &larr; Kembali ke beranda
    </a>

    <div class="auth-card">

        <div class="auth-logo">
            <img src="{{ asset('images/logo-full.svg') }}" alt="Wikrama Literasi" class="auth-logo-img">
        </div>

        <h1>Buat Akun</h1>

        <p class="muted">
            Daftarkan akun untuk mulai menulis.
        </p>

        @if($errors->any())
            <div class="alert alert-error">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('register.store') }}" method="POST">

            @csrf

            <label>Nama Lengkap</label>
            <input type="text"
                   name="name"
                   placeholder="Masukkan nama"
                   value="{{ old('name') }}"
                   required>

            <label>Email</label>
            <input type="email"
                   name="email"
                   placeholder="Masukkan email"
                   value="{{ old('email') }}"
                   required>

            <label>Password</label>
            <input type="password"
                   name="password"
                   placeholder="Minimal 8 karakter"
                   required>

            <label>Konfirmasi Password</label>
            <input type="password"
                   name="password_confirmation"
                   placeholder="Ulangi password"
                   required>

            <button type="submit" class="btn-primary btn-full">
                Daftar
            </button>

        </form>

        <p class="auth-footer">
            Sudah punya akun?
            <a href="{{ route('login') }}">Login</a>
        </p>

    </div>

</div>

@endsection

