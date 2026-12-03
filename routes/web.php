
<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\KategoriController;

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

    // Dashboard
    Route::get('/home', function () {
        return view('home.index');
    })->name('home');

    // Halaman Kategori
    Route::resource('kategori', KategoriController::class);

    // Logout
    Route::post('/logout', function (Request $request) {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    })->name('logout');
});
