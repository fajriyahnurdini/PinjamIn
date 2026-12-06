
<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AlatController;
use App\Http\Controllers\PeminjamanController;

// Halaman Login
Route::get('/', function () {
    return view('auth.login');
})->name('login');

// Proses Login
Route::post('/login', function (Request $request) {
    $credentials = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required'],
    ]);

    if (Auth::attempt($credentials, $request->boolean('remember'))) {
        $request->session()->regenerate();

        return redirect()->intended('/home');
    }

    return back()->withErrors([
        'email' => 'Email atau password yang Anda masukkan salah.',
    ])->onlyInput('email');
})->name('login.store');

// Halaman setelah login
Route::middleware('auth')->group(function () {

    Route::get('/home', function () {
        return view('home.index');
    })->name('home');


    Route::resource('alat', AlatController::class)
        ->only(['index', 'store', 'update', 'destroy']);

    Route::resource('kategori', KategoriController::class)
        ->only(['index', 'store', 'update', 'destroy']);

    Route::resource('user', UserController::class)
        ->only(['index', 'store', 'update', 'destroy']);

    // Peminjaman untuk Peminjam
    Route::get('/peminjaman/katalog', [PeminjamanController::class, 'katalog'])
        ->name('peminjaman.katalog');

    Route::post('/peminjaman/keranjang/{alat}', [PeminjamanController::class, 'tambahKeranjang'])
        ->name('peminjaman.keranjang.tambah');

    Route::get('/peminjaman/keranjang', [PeminjamanController::class, 'keranjang'])
        ->name('peminjaman.keranjang');

    Route::patch('/peminjaman/keranjang/{alat}', [PeminjamanController::class, 'ubahJumlah'])
        ->name('peminjaman.keranjang.ubah');

    Route::delete('/peminjaman/keranjang/{alat}', [PeminjamanController::class, 'hapusKeranjang'])
        ->name('peminjaman.keranjang.hapus');

    Route::post('/logout', function (Request $request) {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    })->name('logout');
});
