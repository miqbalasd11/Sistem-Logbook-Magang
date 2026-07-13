<div class="sidebar p-3">
    <ul class="nav flex-column">

        <li class="nav-item">
            <a href="{{ route('dashboard') }}"
               class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i>
                Dashboard
            </a>
        </li>

        <li class="nav-item">
            <a href="{{ route('mahasiswa.index') }}"
               class="nav-link {{ request()->routeIs('mahasiswa.*') ? 'active' : '' }}">
                <i class="bi bi-people"></i>
                Mahasiswa
            </a>
        </li>

        <li class="nav-item">
            <a href="{{ route('perusahaan.index') }}"
               class="nav-link {{ request()->routeIs('perusahaan.*') ? 'active' : '' }}">
                <i class="bi bi-building"></i>
                Perusahaan
            </a>
        </li>

        <li class="nav-item">
            <a href="{{ route('dosen.index') }}"
               class="nav-link {{ request()->routeIs('dosen.*') ? 'active' : '' }}">
                <i class="bi bi-person-badge"></i>
                Dosen
            </a>
        </li>

        <li class="nav-item">
            <a href="{{ route('kegiatan.index') }}"
               class="nav-link {{ request()->routeIs('kegiatan.*') ? 'active' : '' }}">
                <i class="bi bi-journal-text"></i>
                Kegiatan
            </a>
        </li>

        <li class="nav-item">
            <a href="{{ route('logbook.index') }}"
               class="nav-link {{ request()->routeIs('logbook.*') ? 'active' : '' }}">
                <i class="bi bi-printer"></i>
                Logbook
            </a>
        </li>

        <li class="nav-item">
            <a href="{{ route('dokumentasi.index') }}"
               class="nav-link {{ request()->routeIs('dokumentasi.*') ? 'active' : '' }}">
                <i class="bi bi-image"></i>
                Dokumentasi
            </a>
        </li>

    </ul>
</div>