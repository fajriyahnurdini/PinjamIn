<div class="app-sidebar-menu">
    <div class="sidebar-inner">

        {{-- LOGO --}}
        <div class="sidebar-brand">
            <a href="{{ route('home') }}">
                <span class="sidebar-brand-name">PinjamIn.</span>
                <small>SISTEM PEMINJAMAN ALAT</small>
            </a>
        </div>

        {{-- AREA MENU --}}
        <div class="sidebar-scroll">
            <div id="sidebar-menu">
                <ul class="menu">

                    <li class="menu-title">MENU</li>

                    {{-- DASHBOARD --}}
                    <li class="menu-item">
                        <a href="{{ route('home') }}"
                            class="menu-link {{ request()->routeIs('home') ? 'active' : '' }}">
                            <i class="ti ti-layout-dashboard"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>

                    {{-- MENU ADMIN --}}
                    @if (Auth::user()->role === 'Admin')
                        {{-- DATA MASTER --}}
                        <li class="menu-item">
                            <a href="#menuMaster" data-bs-toggle="collapse"
                                aria-expanded="{{ request()->routeIs('kategori.*') || request()->routeIs('user.*') || request()->routeIs('alat.*') ? 'true' : 'false' }}"
                                class="menu-link {{ request()->routeIs('kategori.*') || request()->routeIs('user.*') || request()->routeIs('alat.*') ? 'active' : '' }}">
                                <i class="ti ti-database"></i>
                                <span>Data Master</span>
                                <i class="ti ti-chevron-down submenu-arrow"></i>
                            </a>

                            <div class="collapse {{ request()->routeIs('kategori.*') || request()->routeIs('user.*') || request()->routeIs('alat.*') ? 'show' : '' }}"
                                id="menuMaster">
                                <ul class="submenu">
                                    <li>
                                        <a href="{{ route('alat.index') }}"
                                            class="{{ request()->routeIs('alat.*') ? 'active' : '' }}">
                                            Alat
                                        </a>
                                    </li>

                                    <li>
                                        <a href="{{ route('kategori.index') }}"
                                            class="{{ request()->routeIs('kategori.*') ? 'active' : '' }}">
                                            Kategori
                                        </a>
                                    </li>

                                    <li>
                                        <a href="{{ route('user.index') }}"
                                            class="{{ request()->routeIs('user.*') ? 'active' : '' }}">
                                            Pengguna
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </li>

                        {{-- TRANSAKSI --}}
                        <li class="menu-item">
                            <a href="#menuTransaksi" data-bs-toggle="collapse" aria-expanded="false" class="menu-link">
                                <i class="ti ti-clipboard-list"></i>
                                <span>Transaksi</span>
                                <i class="ti ti-chevron-down submenu-arrow"></i>
                            </a>

                            <div class="collapse" id="menuTransaksi">
                                <ul class="submenu">
                                    <li><a href="#">Peminjaman</a></li>
                                    <li><a href="#">Pengembalian</a></li>
                                </ul>
                            </div>
                        </li>

                        {{-- LAPORAN --}}
                        <li class="menu-item">
                            <a href="#" class="menu-link">
                                <i class="ti ti-file-chart"></i>
                                <span>Laporan</span>
                            </a>
                        </li>

                        {{-- MENU PETUGAS --}}
                    @elseif (Auth::user()->role === 'Petugas')
                        <li class="menu-item">
                            <a href="#menuOperasional" data-bs-toggle="collapse" aria-expanded="false"
                                class="menu-link">
                                <i class="ti ti-clipboard-list"></i>
                                <span>Operasional</span>
                                <i class="ti ti-chevron-down submenu-arrow"></i>
                            </a>

                            <div class="collapse" id="menuOperasional">
                                <ul class="submenu">
                                    <li><a href="#">Persetujuan Peminjaman</a></li>
                                    <li><a href="#">Pengembalian</a></li>
                                </ul>
                            </div>
                        </li>

                        <li class="menu-item">
                            <a href="#" class="menu-link">
                                <i class="ti ti-file-chart"></i>
                                <span>Laporan</span>
                            </a>
                        </li>

                        {{-- MENU PEMINJAM --}}
                    @elseif (Auth::user()->role === 'Peminjam')
                        <li class="menu-item">
                            <a href="#menuPeminjam" data-bs-toggle="collapse" aria-expanded="false" class="menu-link">
                                <i class="ti ti-package"></i>
                                <span>Peminjaman</span>
                                <i class="ti ti-chevron-down submenu-arrow"></i>
                            </a>

                            <div class="collapse" id="menuPeminjam">
                                <ul class="submenu">
                                    <li><a href="#">Katalog Alat</a></li>
                                    <li><a href="#">Peminjaman Saya</a></li>
                                    <li><a href="#">Pengembalian Saya</a></li>
                                </ul>
                            </div>
                        </li>
                    @endif

                </ul>
            </div>
        </div>

        {{-- AKUN DAN LOGOUT --}}
        <div class="sidebar-account">

            <div class="sidebar-account-info">
                <div class="sidebar-account-icon">
                    <i class="ti ti-user-circle"></i>
                </div>

                <div class="sidebar-account-text">
                    <strong>{{ Auth::user()->name }}</strong>
                    <small>{{ Auth::user()->role }}</small>
                </div>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit" class="sidebar-logout">
                    <i class="ti ti-logout"></i>
                    <span>Keluar</span>
                </button>
            </form>

        </div>

    </div>
</div>
