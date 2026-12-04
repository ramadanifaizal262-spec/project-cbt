<aside class="sidebar">

    <a href="{{ route('home') }}" class="brand">
        <img src="{{ asset('images/logo-mark-light.svg') }}" alt="" class="brand-mark">
        <span>Wikrama<br><b>Literasi</b></span>
    </a>

    <p class="sidebar-title">MENU ADMIN</p>

    <nav>
        <a href="{{ route('admin.dashboard') }}"
           class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            Dashboard
        </a>

        <a href="{{ route('admin.works.index') }}"
           class="{{ request()->routeIs('admin.works.*') ? 'active' : '' }}">
            Daftar Karya
        </a>

        <a href="{{ route('admin.users.index') }}"
           class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
            Kelola Akun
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
                <small>Administrator</small>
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