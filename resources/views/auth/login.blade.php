
@extends('layouts.app')

@section('title', 'Login')

@section('content')

<div class="auth-page">

    <a href="{{ route('home') }}" class="auth-back">
        <-Kembali ke beranda
    </a>

    <div class="auth-card">

        <div class="auth-logo">
            <img src="{{ asset('images/logo-full.svg') }}" alt="Wikrama Literasi" class="auth-logo-img">
        </div>

        <h1>Selamat Datang!</h1>

        <p class="muted">
            Silakan login untuk melanjutkan.
        </p>

        @if(session('error'))
            <div class="alert alert-error">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-error">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.store') }}" method="POST">

            @csrf

            <label>Email</label>
            <input type="email"
                   name="email"
                   placeholder="Masukkan email"
                   value="{{ old('email') }}"
                   required>

            <label>Password</label>
            <input type="password"
                   name="password"
                   placeholder="Masukkan password"
                   required>

            <button type="submit" class="btn-primary btn-full">
                Login
            </button>

        </form>

        <p class="auth-footer">
            Belum mempunyai akun?
            <a href="{{ route('register') }}">Daftar</a>
        </p>

    </div>

</div>

@endsection

