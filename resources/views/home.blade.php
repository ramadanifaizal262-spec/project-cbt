@extends('layouts.app')

@section('title', 'Beranda | Wikrama Literasi')

@section('content')

<header class="navbar">
    <a href="{{ route('home') }}" class="brand brand-dark">
        <img src="{{ asset('images/logo-full.svg') }}" alt="Wikrama Literasi" class="brand-full">
    </a>

    <nav class="navbar-menu">
        <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Beranda</a>
        <a href="#karya">Karya</a>
    </nav>

    <div class="navbar-button">
        @guest
        <a href="{{ route('login') }}" class="btn-outline">Masuk</a>
        <a href="{{ route('register') }}" class="btn-primary">Daftar</a>
        @else
        @if(auth()->user()->role === 'admin')
        <a href="{{ route('admin.dashboard') }}" class="btn-primary">Dashboard</a>
        @else
        <a href="{{ route('user.dashboard') }}" class="btn-primary">Dashboard</a>
        @endif
        @endguest
    </div>
</header>

<main class="landing">
    <section class="hero">
        <div class="hero-content">
            <p class="eyebrow">Wikrama Literasi</p>
            <h1>Tempat siswa Wikrama <span>berbagi karya tulis.</span></h1>
            <p>
                Tulis cerpen, puisi, atau artikel, lalu simpan dan bagikan ke teman-teman.
            </p>

            <div class="hero-buttons">
                @guest
                <a href="{{ route('register') }}" class="btn-primary">Mulai Menulis</a>
                <a href="#karya" class="btn-outline">Lihat Karya</a>
                @else
                @if(auth()->user()->role === 'admin')
                <a href="{{ route('admin.dashboard') }}" class="btn-primary">Buka Dashboard</a>
                @else
                <a href="{{ route('works.create') }}" class="btn-primary">Tulis Karya</a>
                @endif
                <a href="#karya" class="btn-outline">Lihat Karya</a>
                @endguest
            </div>
        </div>

        <div class="hero-art">
            <img src="{{ asset('images/orang-membaca.jpg') }}" alt="Siswa sedang membaca buku"
                class="hero-reading-image">
        </div>
    </section>

    {{-- Fitur populer: menampilkan karya dengan like terbanyak --}}
    <section class="public-works">
        <div class="section-heading">
            <h2>Paling Disukai</h2>
            <p>Karya yang paling banyak disukai warga Wikrama.</p>
        </div>

        <div class="public-work-grid">
            @forelse($popularWorks as $work)
            <article class="public-work-card">
                <div class="public-work-meta">
                    <span class="work-category">{{ $work->category->name ?? 'Tanpa kategori' }}</span>
                    <span>{{ $work->likes_count }} suka</span>
                </div>

                <h3>{{ $work->title }}</h3>
                <p>{{ Str::limit(strip_tags($work->content), 130) }}</p>

                <div class="public-work-footer">
                    <small>Oleh {{ $work->user->name ?? '-' }}</small>

                    @auth
                    @if(auth()->user()->role === 'admin')
                    <a href="{{ route('admin.works.show', $work) }}">Baca selengkapnya</a>
                    @else
                    <a href="{{ route('works.show', $work) }}">Baca selengkapnya</a>
                    @endif
                    @else
                    <a href="{{ route('login') }}">Masuk untuk membaca</a>
                    @endauth
                </div>
            </article>
            @empty
            <div class="empty-state-card">
                <p>Belum ada karya yang disukai.</p>
            </div>
            @endforelse
        </div>
    </section>

    <section class="public-works" id="karya">
        <div class="section-heading">
            <h2>Karya Terbaru</h2>
            <p>Tulisan terbaru dari siswa Wikrama.</p>
        </div>

        <div class="public-work-grid">
            @forelse($works as $work)
            <article class="public-work-card">
                <div class="public-work-meta">
                    <span class="work-category">{{ $work->category->name ?? 'Tanpa kategori' }}</span>
                    <span>{{ $work->likes_count }} suka</span>
                </div>

                <h3>{{ $work->title }}</h3>

                <p>{{ Str::limit(strip_tags($work->content), 130) }}</p>

                <div class="public-work-footer">
                    <small>Oleh {{ $work->user->name ?? '-' }}</small>

                    @auth
                    @if(auth()->user()->role === 'admin')
                    <a href="{{ route('admin.works.show', $work) }}">Baca selengkapnya</a>
                    @else
                    <a href="{{ route('works.show', $work) }}">Baca selengkapnya</a>
                    @endif
                    @else
                    <a href="{{ route('login') }}">Masuk untuk membaca</a>
                    @endauth
                </div>
            </article>
            @empty
            <div class="empty-state-card">
                <p>Belum ada karya yang dipublikasikan.</p>
            </div>
            @endforelse
        </div>

        @if($works->hasPages())
        <div class="pagination-wrap">
            {{ $works->links() }}
        </div>
        @endif
    </section>
</main>

<footer class="footer">
    <p>&copy; {{ date('Y') }} Wikrama Literasi. Ruang berkarya untuk siswa.</p>
</footer>

@endsection