<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
    
    <div class="app-brand demo">
        <a href="{{ route('diagnosa.form') }}" class="app-brand-link d-flex align-items-center">
            <img src="{{ asset('assets/img/elements/Logo.png') }}" alt="Logo Sistem Pakar"
                style="height: 70px; width: auto; max-width: 240px; object-fit: contain;">
        </a>

        <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto">
            <i class="bx bx-chevron-left d-block d-xl-none align-middle"></i>
        </a>
    </div>

    <div class="menu-divider mt-0"></div>

    <div class="menu-inner-shadow"></div>

    @if(auth()->check())
        <!-- Profile info untuk Admin -->
        <div class="px-3 py-2">
            <a href="{{ route('profile.index') }}" class="d-flex align-items-center gap-2 mb-3 text-decoration-none text-body">
                <img src="{{ auth()->user()->photo_url }}" alt="avatar" class="rounded-circle object-fit-cover" width="40" height="40">
                <div>
                    <div class="fw-bold">{{ auth()->user()->name ?? 'Administrator' }}</div>
                    <small class="badge bg-label-primary">Administrator</small>
                </div>
            </a>
        </div>

        <ul class="menu-inner py-1" id="sidebar-menu-list">
            <!-- Dashboards -->
            <li class="menu-item {{ request()->is('dashboard') ? 'active open' : '' }}">
                <a href="{{ route('dashboard') }}" class="menu-link">
                    <i class="menu-icon tf-icons bx bx-home-smile"></i>
                    <div class="text-truncate" data-i18n="Dashboards">Dashboards</div>
                </a>
            </li>

            <!-- Data Utama -->
            <li class="menu-header small text-uppercase">
                <span class="menu-header-text">Data Utama</span>
            </li>
            <li class="menu-item {{ request()->is('gejala*') || request()->is('penyakit*') || request()->is('aturan-cf*') ? 'active open' : '' }}">
                <a href="javascript:void(0);" class="menu-link menu-toggle">
                    <i class="menu-icon tf-icons bx bx-layout"></i>
                    <div class="text-truncate" data-i18n="data utama">Data Utama</div>
                </a>

                <ul class="menu-sub">
                    <li class="menu-item {{ request()->is('gejala*') ? 'active' : '' }}">
                        <a href="{{ route('gejala.index') }}" class="menu-link">
                            <div class="text-truncate" data-i18n="gejala">Gejala</div>
                        </a>
                    </li>
                    <li class="menu-item {{ request()->is('penyakit*') ? 'active' : '' }}">
                        <a href="{{ route('penyakit.index') }}" class="menu-link">
                            <div class="text-truncate" data-i18n="hama dan penyakit">Hama dan Penyakit</div>
                        </a>
                    </li>
                    <li class="menu-item {{ request()->is('aturan-cf*') ? 'active' : '' }}">
                        <a href="{{ route('aturan-cf.index') }}" class="menu-link">
                            <div class="text-truncate" data-i18n="aturan certainly factor">Rules Certainty Factor</div>
                        </a>
                    </li>
                </ul>
            </li>

            <!-- CBR & CF -->
            <li class="menu-header small text-uppercase">
                <span class="menu-header-text">CBR & CF</span>
            </li>
            <li class="menu-item {{ request()->is('diagnosa*') ? 'active open' : '' }}">
                <a href="{{ route('diagnosa.form') }}" class="menu-link">
                    <i class="menu-icon tf-icons bx bx-brain"></i>
                    <div class="text-truncate" data-i18n="Diagnosa">Diagnosa</div>
                </a>
            </li>
            <li class="menu-item {{ request()->routeIs('riwayat.diagnosa') ? 'active' : '' }}">
                <a href="{{ route('riwayat.diagnosa') }}" class="menu-link">
                    <i class="menu-icon tf-icons bx bx-history"></i>
                    <div class="text-truncate" data-i18n="Riwayat Diagnosa">Riwayat Diagnosa</div>
                </a>
            </li>
            
            <!-- Perbandingan -->
            <li class="menu-header small text-uppercase"><span class="menu-header-text">Perbandingan</span></li>
            <li class="menu-item {{ request()->is('perbandingan-akurasi*') ? 'active open' : '' }}">
                <a href="{{ route('perbandingan.akurasi') }}" class="menu-link">
                    <i class="menu-icon tf-icons bx bx-check-double"></i>
                    <div class="text-truncate" data-i18n="Basic">Perbandingan</div>
                </a>
            </li>

            <!-- Pengaturan Akun -->
            <li class="menu-header small text-uppercase">
                <span class="menu-header-text">Pengaturan</span>
            </li>
            <li class="menu-item {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                <a href="{{ route('profile.index') }}" class="menu-link">
                    <i class="menu-icon tf-icons bx bx-user-circle"></i>
                    <div class="text-truncate">Profil Saya</div>
                </a>
            </li>
            <li class="menu-item {{ request()->routeIs('user.*') ? 'active' : '' }}">
                <a href="{{ route('user.index') }}" class="menu-link">
                    <i class="menu-icon tf-icons bx bx-group"></i>
                    <div class="text-truncate">Manajemen User</div>
                </a>
            </li>

        </ul>

    @else
        <!-- Profile info untuk Guest / Tamu -->
        <div class="px-3 py-2">
            <div class="d-flex align-items-center gap-2 mb-3 p-2 bg-label-success rounded">
                <i class="bx bx-user-circle text-success fs-3"></i>
                <div>
                    <div class="fw-bold text-success">Pengguna Tamu</div>
                    <small class="badge bg-success text-white">Mode Akses Terbatas</small>
                </div>
            </div>
        </div>

        <ul class="menu-inner py-1" id="sidebar-menu-list">
            <!-- Menu Terbatas untuk Guest -->
            <li class="menu-header small text-uppercase">
                <span class="menu-header-text">Uji Coba Diagnosa</span>
            </li>
            
            <!-- Diagnosa Gabungan -->
            <li class="menu-item {{ request()->routeIs('diagnosa.form') ? 'active' : '' }}">
                <a href="{{ route('diagnosa.form') }}" class="menu-link">
                    <i class="menu-icon tf-icons bx bx-brain text-success"></i>
                    <div class="text-truncate">Diagnosa</div>
                </a>
            </li>

            <li class="menu-header small text-uppercase mt-4">
                <span class="menu-header-text">Autentikasi</span>
            </li>
            <li class="menu-item">
                <a href="{{ route('guest.logout') }}" class="menu-link text-danger fw-semibold">
                    <i class="menu-icon tf-icons bx bx-log-in-circle text-danger"></i>
                    <div class="text-truncate ">Keluar</div>
                </a>
            </li>
        </ul>
    @endif
</aside>
