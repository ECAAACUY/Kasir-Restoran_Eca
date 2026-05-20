<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ProductController;
use App\Models\Product;

use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return view('welcome');
})->name('login');

Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

use App\Models\User;
use App\Models\Transaction;

Route::get('/dashboard', function () {
    $totalProduk = Product::count();
    $totalUser = User::count();
    $transaksiHariIni = Transaction::whereDate('created_at', today())->count();
    $pendapatanHariIni = Transaction::whereDate('created_at', today())->sum('total');
    $transaksiTerakhir = Transaction::with('details')->latest()->take(3)->get();
    
    return view('dashboard', compact('totalProduk', 'totalUser', 'transaksiHariIni', 'pendapatanHariIni', 'transaksiTerakhir'));
});

Route::get('/produk', function () {
    $products = Product::all();
    return view('produk', compact('products'));
});

Route::post('/produk', [ProductController::class, 'store'])->name('produk.store');
Route::put('/produk/{id}', [ProductController::class, 'update'])->name('produk.update');
Route::delete('/produk/{id}', [ProductController::class, 'destroy'])->name('produk.destroy');

Route::get('/transaksi', function () {
    $products = Product::all();
    return view('transaksi', compact('products'));
});

Route::get('/stok', function () {
    $products = Product::all();
    return view('stok', compact('products'));
});

use App\Http\Controllers\UserController;
use App\Http\Controllers\TransactionController;

Route::get('/user', [UserController::class, 'index'])->name('user.index');
Route::post('/user', [UserController::class, 'store'])->name('user.store');
Route::put('/user/{id}', [UserController::class, 'update'])->name('user.update');
Route::delete('/user/{id}', [UserController::class, 'destroy'])->name('user.destroy');

Route::post('/checkout', [TransactionController::class, 'checkout'])->name('checkout');

Route::get('/dashboard-petugas', function () {
    $totalProduk = Product::count();
    $transaksiHariIni = Transaction::whereDate('created_at', today())->count();
    $pendapatanHariIni = Transaction::whereDate('created_at', today())->sum('total');
    $transaksiTerakhir = Transaction::with('details')->latest()->take(3)->get();
    
    return view('dashboard-petugas', compact('totalProduk', 'transaksiHariIni', 'pendapatanHariIni', 'transaksiTerakhir'));
});

Route::get('/produk-petugas', function () {
    $products = Product::all();
    return view('produk-petugas', compact('products'));
});

Route::get('/transaksi-petugas', function () {
    $products = Product::all();
    return view('transaksi-petugas', compact('products'));
});

Route::get('/stok-petugas', function () {
    $products = Product::all();
    return view('stok-petugas', compact('products'));
});
