<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title>@yield('title', 'Dashboard') | PinjamIn</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Sistem Informasi Peminjaman Alat Sekolah PinjamIn">

    <!-- Favicon -->
    <link rel="shortcut icon" href="{{ asset('silva/assets/images/favicon.ico') }}">

    <!-- Silva CSS -->
    <link href="{{ asset('silva/assets/css/app.min.css') }}" rel="stylesheet">
    <link href="{{ asset('silva/assets/css/icons.min.css') }}" rel="stylesheet">

    <!-- PinjamIn Theme -->
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/dist/tabler-icons.min.css" rel="stylesheet">

    @stack('styles')
</head>

<body data-menu-color="light" data-sidebar="default">

    <div id="app-layout">

        <!-- Navbar -->
        @include('components.navbar')

        <!-- Sidebar -->
        @include('components.sidebar')

        <!-- Main Content -->
        <div class="content-page">
            <div class="content">

                <div class="container-fluid">

                    @yield('content')

                </div>

            </div>

            <!-- Footer -->
            <footer class="footer">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col fs-13 text-muted text-center">
                            &copy; {{ date('Y') }} PinjamIn.
                            Sistem Peminjaman Alat Sekolah.
                        </div>
                    </div>
                </div>
            </footer>

        </div>
        <!-- End Content Page -->

    </div>
    <!-- End App Layout -->

    <!-- Silva JavaScript -->
    <script src="{{ asset('silva/assets/libs/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('silva/assets/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('silva/assets/libs/simplebar/simplebar.min.js') }}"></script>
    <script src="{{ asset('silva/assets/libs/node-waves/waves.min.js') }}"></script>
    <script src="{{ asset('silva/assets/libs/waypoints/lib/jquery.waypoints.min.js') }}"></script>
    <script src="{{ asset('silva/assets/libs/jquery.counterup/jquery.counterup.min.js') }}"></script>
    <script src="{{ asset('silva/assets/libs/feather-icons/feather.min.js') }}"></script>
    <script src="{{ asset('silva/assets/js/app.js') }}"></script>
    <script src="{{ asset('js/app.js') }}"></script>


    @stack('scripts')

</body>

</html>
