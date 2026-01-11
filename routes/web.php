<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
// PASTIKAN DUA BARIS DI BAWAH INI ADA:
use App\Http\Controllers\Front\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\Auth\RegisterController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// 1. Home
Route::get('/', [ProductController::class, 'index'])->name('home');

// Cart Routes are now protected
// 2. Logout
Route::get('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/')->with('status', 'Berhasil keluar.');
})->name('logout');

// 3. Auth Group & Protected Routes
Route::get('/login', [App\Http\Controllers\Auth\LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [App\Http\Controllers\Auth\LoginController::class, 'login']);

// Rute Registrasi
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

Route::get('/auth/google', function () {
    return Socialite::driver('google')->redirect();
});

Route::get('/auth/google/callback', function () {
    $googleUser = Socialite::driver('google')->user();
    
    $user = User::updateOrCreate([
        'email' => $googleUser->email,
    ], [
        'name' => $googleUser->name,
        'google_id' => $googleUser->id,
        'password' => Hash::make(Str::random(24)),
        'role' => 'user',
    ]);

    Auth::login($user);
    return redirect('/');
});

// Cart Routes (Public)
Route::get('/cart', [CartController::class, 'index'])->name('cart');
Route::get('/add-to-cart/{id}', [CartController::class, 'add'])->name('add_to_cart');
Route::patch('/update-cart', [CartController::class, 'update'])->name('update_cart');
Route::delete('/remove-from-cart', [CartController::class, 'remove'])->name('remove_from_cart');

Route::middleware(['auth'])->group(function () {
    Route::post('/checkout', [CartController::class, 'checkout'])->name('checkout');
});