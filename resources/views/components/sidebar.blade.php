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
                        <a href="{{ route('home') }}" class="menu-link active">
                            <i data-feather="home"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>

                    {{-- MENU ADMIN --}}
                    @if (Auth::user()->role === 'Admin')
                        {{-- DATA MASTER --}}
                        <li class="menu-item">
                            <a href="#menuMaster" data-bs-toggle="collapse" aria-expanded="false" class="menu-link">
                                <i data-feather="database"></i>
                                <span>Data Master</span>
                                <i data-feather="chevron-down" class="submenu-arrow"></i>
                            </a>

                            <div class="collapse" id="menuMaster">
                                <ul class="submenu">
                                    <li><a href="#">Data Alat</a></li>

                                    <li class="menu-item">
                                        <a href="{{ route('kategori.index') }}"
                                            class="menu-link {{ request()->routeIs('kategori.*') ? 'active' : '' }}">

                                            <i data-feather="layers"></i>
                                            <span>Kategori</span>

                                        </a>
                                    </li>

                                    <li><a href="#">Pengguna</a></li>
                                </ul>
                            </div>
                        </li>

                        {{-- TRANSAKSI --}}
                        <li class="menu-item">
                            <a href="#menuTransaksi" data-bs-toggle="collapse" aria-expanded="false" class="menu-link">
                                <i data-feather="clipboard"></i>
                                <span>Transaksi</span>
                                <i data-feather="chevron-down" class="submenu-arrow"></i>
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
                                <i data-feather="file-text"></i>
                                <span>Laporan</span>
                            </a>
                        </li>


                        {{-- MENU PETUGAS --}}
                    @elseif(Auth::user()->role === 'Petugas')
                        <li class="menu-item">
                            <a href="#menuOperasional" data-bs-toggle="collapse" aria-expanded="false"
                                class="menu-link">
                                <i data-feather="clipboard"></i>
                                <span>Operasional</span>
                                <i data-feather="chevron-down" class="submenu-arrow"></i>
                            </a>

                            <div class="collapse" id="menuOperasional">
                                <ul class="submenu">
                                    <li>
                                        <a href="#">Persetujuan Peminjaman</a>
                                    </li>
                                    <li>
                                        <a href="#">Pengembalian</a>
                                    </li>
                                </ul>
                            </div>
                        </li>

                        <li class="menu-item">
                            <a href="#" class="menu-link">
                                <i data-feather="file-text"></i>
                                <span>Laporan</span>
                            </a>
                        </li>

                        {{-- MENU PEMINJAM --}}
                    @elseif(Auth::user()->role === 'Peminjam')
                        <li class="menu-item">
                            <a href="#menuPeminjam" data-bs-toggle="collapse" aria-expanded="false" class="menu-link">
                                <i data-feather="package"></i>
                                <span>Peminjaman</span>
                                <i data-feather="chevron-down" class="submenu-arrow"></i>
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
                    <i data-feather="user"></i>
                </div>

                <div class="sidebar-account-text">
                    <strong>{{ Auth::user()->name }}</strong>
                    <small>{{ Auth::user()->role }}</small>
                </div>

            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit" class="sidebar-logout">
                    <i data-feather="log-out"></i>
                    <span>Keluar</span>
                </button>
            </form>

        </div>

    </div>
</div>
