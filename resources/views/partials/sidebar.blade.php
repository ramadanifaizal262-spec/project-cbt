<aside class="sidebar">

    <a href="{{ route('home') }}" class="brand">
        <img src="{{ asset('images/logo-mark-light.svg') }}" alt="" class="brand-mark">
        <span>Wikrama<br><b>Literasi</b></span>
    </a>

    <p class="sidebar-title">MENU UTAMA</p>

    <nav>
        <a href="{{ route('user.dashboard') }}"
           class="{{ request()->routeIs('user.dashboard') ? 'active' : '' }}">
            Dashboard
        </a>

        <a href="{{ route('works.index') }}"
           class="{{ request()->routeIs('works.*') && !request()->routeIs('works.create') ? 'active' : '' }}">
            Jelajahi Karya
        </a>

        <a href="{{ route('works.create') }}"
           class="{{ request()->routeIs('works.create') ? 'active' : '' }}">
            Buat Karya
        </a>

        {{-- Ditambahkan: menu riwayat baca --}}
        <a href="{{ route('history.index') }}"
           class="{{ request()->routeIs('history.*') ? 'active' : '' }}">
            Riwayat Baca
        </a>
    </nav>

    <div class="sidebar-bottom">

        <p class="sidebar-title">AKUN</p>

        <div class="user-profile">
            <div class="profile-icon">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>

            <div class="profile-info">
                <strong>{{ auth()->user()->name }}</strong>
                <small>Pengguna</small>
            </div>
        </div>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="logout-button">
                Keluar
            </button>
        </form>

    </div>

</aside>