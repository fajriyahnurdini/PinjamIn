<!-- Topbar Start -->
<div class="topbar-custom">
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center">

            {{-- LEFT NAVBAR --}}
            <ul class="list-unstyled topnav-menu mb-0 d-flex align-items-center">
                <li>
                    <button class="button-toggle-menu nav-link" type="button">
                        <i class="ti ti-menu-2 noti-icon"></i>
                    </button>
                </li>

                <li class="d-none d-sm-block ms-3">
                    <h5 class="mb-0" id="greeting-text">
                        Selamat datang, {{ Auth::user()->name }}!
                    </h5>
                </li>
            </ul>

            {{-- RIGHT NAVBAR --}}
            <ul class="list-unstyled topnav-menu mb-0 d-flex align-items-center">

                {{-- NOTIFICATION --}}
                <li class="dropdown notification-list topbar-dropdown">
                    <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown" data-bs-trigger="click" href="#"
                        role="button" aria-expanded="false">

                        <img src="https://cdn.jsdelivr.net/npm/@tabler/icons@latest/icons/filled/bell.svg"
                            class="navbar-notification-icon" alt="">
                    </a>

                    <div class="dropdown-menu dropdown-menu-end dropdown-lg">
                        <div class="dropdown-item noti-title">
                            <h5 class="m-0">Notifikasi</h5>
                        </div>

                        <div class="p-3 text-center text-muted">
                            <i class="ti ti-bell-off mb-2"></i>
                            <p class="mb-0 fs-13">Belum ada notifikasi.</p>
                        </div>
                    </div>
                </li>

            </ul>
        </div>
    </div>
</div>
<!-- Topbar End -->
