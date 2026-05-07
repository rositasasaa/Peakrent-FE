<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use Illuminate\Http\Request;


Route::get('/', function () {
    return view('welcome'); // atau home kamu
});

Route::get('/produk', [ProductController::class, 'index']);

Route::get('/panduan', function () {
    return view('panduan');
});

Route::middleware('auth')->group(function () {

    Route::get('/keranjang', function () {
        return view('keranjang');
    })->name('keranjang');
});

use Illuminate\Support\Facades\Auth;

Route::get('/login', function () {
    return view('login');
})->name('login');

Route::get('/register', function () {
    return view('register');
});

Route::post('/login', function (Request $request) {

    $credentials = $request->only('email', 'password');

    if (Auth::attempt($credentials)) {
        return redirect('/'); // sukses login
    }

    return back()->with('error', 'Email atau password salah');

});

use App\Models\User;
use Illuminate\Support\Facades\Hash;

Route::post('/register', function (Request $request) {

    // VALIDASI DULU
    $request->validate([
        'name' => 'required',
        'email' => 'required|email|unique:users',
        'phone' => 'required',
        'password' => 'required|confirmed|min:6',
    ]);

    // SIMPAN
    User::create([
        'name' => $request->name,
        'email' => $request->email,
        'phone' => $request->phone,
        'password' => Hash::make($request->password),
    ]);

    return redirect('/login')->with('success', 'Berhasil daftar!');
});


Route::post('/logout', function(){
    Auth::logout();
    return redirect('/');
});

Route::get('/pesanan', function () {
    return view('pesanan', [
        'pesanan' => []
    ]);
});

Route::get('/formulir', function () {
    return view('formulir');
})->name('formulir');

Route::get('/pembayaran', function () {
    return view('pembayaran');
})->name('pembayaran');

Route::get('/lupa-password', function () {
    return view('lupapw');
})->name('lupa.password');

Route::get('/reset-password', function () {
    return view('resetpw');
})->name('reset.password');

Route::get('/admin/login', function () {
    return view('admin.loginadmin');
});

Route::get('/admin/dashboard', function () {
    return view('admin.dashboard');
});

Route::get('/admin/produk', function () {
    return view('admin.produk');
});

Route::get('/admin/produk/tambah', function () {
    return view('admin.tambahproduk');
});
