
<aside class="sidebar">

    <a href="{{ route('dashboard') }}" class="brand">
        <div class="brand-icon">🌤️</div>
        <div>
            <h2>Cuaca<span>Pintar</span></h2>
            <p>Weather Information System</p>
        </div>
    </a>

    <div class="menu-title">MENU UTAMA</div>

    <nav class="user-menu" aria-label="Navigasi utama">

        <a href="{{ route('dashboard') }}"
           class="{{ request()->routeIs('dashboard') ? 'active' : '' }}"
           @if(request()->routeIs('dashboard')) aria-current="page" @endif>
            <span>🏠</span>
            Dashboard
        </a>

        <a href="{{ route('cuaca.prediksi') }}"
           class="{{ request()->routeIs('cuaca.prediksi', 'cuaca.pilih-lokasi') ? 'active' : '' }}"
           @if(request()->routeIs('cuaca.prediksi', 'cuaca.pilih-lokasi')) aria-current="page" @endif>
            <span>🌤️</span>
            Prediksi Cuaca
        </a>

        <div class="menu-disabled">
            <span>📊</span>
            Prakiraan Cuaca
            <small>Segera</small>
        </div>

        <div class="menu-disabled">
            <span>🌊</span>
            Pasang Surut
            <small>Segera</small>
        </div>

        <div class="menu-disabled">
            <span>📋</span>
            Riwayat Pencarian
            <small>Segera</small>
        </div>

    </nav>

    <div class="menu-section">

        <div class="menu-title">AKUN</div>

        <nav class="user-menu" aria-label="Navigasi akun">

            <div class="menu-disabled">
                <span>👤</span>
                Profil Pengguna
                <small>Segera</small>
            </div>

        </nav>

    </div>

    <div class="sidebar-info">
        <strong>CuacaPintar</strong>
        <p>
            Informasi cuaca dan kelautan untuk mendukung
            aktivitas sehari-hari dan masyarakat pesisir.
        </p>
    </div>

    <form action="{{ route('logout') }}" method="POST" class="sidebar-logout">
        @csrf
        <button type="submit">
            <span>↪</span>
            Logout
        </button>
    </form>

</aside>
