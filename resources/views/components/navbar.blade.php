<!-- Topbar Start -->
<div class="topbar-custom">
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center">

            <!-- Left Navbar -->
            <ul class="list-unstyled topnav-menu mb-0 d-flex align-items-center">
                <li>
                    <button class="button-toggle-menu nav-link">
                        <i data-feather="menu" class="noti-icon"></i>
                    </button>
                </li>

                <li class="d-none d-lg-block ms-2">
                    <h5 class="mb-0">
                        @yield('page-title', 'Dashboard')
                    </h5>
                </li>
            </ul>

            <!-- Right Navbar -->
            <ul class="list-unstyled topnav-menu mb-0 d-flex align-items-center">

                <!-- Search -->
                <li class="d-none d-md-block">
                    <form action="#" method="GET" class="position-relative topbar-search">
                        <input type="search" name="q" class="form-control bg-light border-light ps-4"
                            placeholder="Cari alat..." autocomplete="off">

                        <i data-feather="search" class="position-absolute text-muted top-50 translate-middle-y ms-2"
                            style="width: 16px;"></i>
                    </form>
                </li>

                <!-- Notification -->
                <li class="dropdown notification-list topbar-dropdown">
                    <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown" href="#" role="button"
                        aria-expanded="false">
                        <i data-feather="bell" class="noti-icon"></i>
                    </a>

                    <div class="dropdown-menu dropdown-menu-end dropdown-lg">
                        <div class="dropdown-item noti-title">
                            <h5 class="m-0">Notifikasi</h5>
                        </div>

                        <div class="p-3 text-center text-muted">
                            <i data-feather="bell-off" class="mb-2"></i>
                            <p class="mb-0 fs-13">
                                Belum ada notifikasi.
                            </p>
                        </div>
                    </div>
                </li>

            </ul>
        </div>
    </div>
</div>
<!-- Topbar End -->
