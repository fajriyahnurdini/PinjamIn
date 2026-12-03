<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title>Login | PinjamIn</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="description" content="Sistem Informasi Peminjaman Alat Sekolah PinjamIn">
    <meta name="theme-color" content="#647c9b">

    <!-- Favicon -->
    <link rel="shortcut icon" href="{{ asset('silva/assets/images/favicon.ico') }}">

    <!-- Silva CSS -->
    <link href="{{ asset('silva/assets/css/app.min.css') }}" rel="stylesheet">
    <link href="{{ asset('silva/assets/css/icons.min.css') }}" rel="stylesheet">

    <!-- Google Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <!-- Custom Login CSS -->
    <link href="{{ asset('css/login.css') }}" rel="stylesheet">
</head>

<body>

    <div class="login-wrapper">

        <div class="login-card">

            <!-- Brand -->
            <div class="text-center">
                <div class="brand-name">PinjamIn.</div>
                <div class="brand-subtitle">SISTEM PEMINJAMAN ALAT</div>
            </div>

            <!-- Title -->
            <div class="text-center">
                <h3 class="login-title">Selamat Datang!</h3>
                <p class="login-description">
                    Silakan masuk untuk melanjutkan ke akun Anda.
                </p>
            </div>

            <!-- Error Message -->
            @if ($errors->any())
                <div class="alert alert-danger" role="alert">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <!-- Login Form -->
            <form action="{{ route('login.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>

                    <input type="email" class="form-control" id="email" name="email"
                        placeholder="Masukkan email Anda" value="{{ old('email') }}" autocomplete="email" required
                        autofocus>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>

                    <input type="password" class="form-control" id="password" name="password"
                        placeholder="Masukkan password Anda" autocomplete="current-password" required>
                </div>

                <div class="mb-3">
                    <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="remember" name="remember">

                        <label class="form-check-label text-muted small" for="remember">
                            Ingat saya
                        </label>
                    </div>
                </div>

                <button type="submit" class="btn btn-login">
                    Masuk ke PinjamIn
                </button>

            </form>

            <!-- Footer -->
            <div class="login-footer">
                &copy; {{ date('Y') }} PinjamIn. Sistem Peminjaman Alat Sekolah.
            </div>

        </div>

    </div>

    <!-- Silva JavaScript -->
    <script src="{{ asset('silva/assets/libs/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('silva/assets/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('silva/assets/libs/simplebar/simplebar.min.js') }}"></script>
    <script src="{{ asset('silva/assets/libs/node-waves/waves.min.js') }}"></script>
    <script src="{{ asset('silva/assets/libs/feather-icons/feather.min.js') }}"></script>
    <script src="{{ asset('silva/assets/js/app.js') }}"></script>

</body>

</html>
