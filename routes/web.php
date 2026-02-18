<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use  App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use  App\Http\Controllers\Auth\OtpLoginController; 
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Auth\EmailOtpLoginController;
use App\Http\Controllers\CheckOutController; 
use App\Http\Controllers\FavoriteController;





Route::get('/welcome', function () {
    return view('welcome');
})->name('welcome');

Route::get('/', function () {
    return view('layouts.home');
})->name('home');




Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware('auth')
    ->name('dashboard');


Route::post('/logout', function () {
    Auth::logout();
    return redirect('/');
})->name('logout');

Route::get('/admindashboard', function () {
    return view('admin.dashboard');
})->middleware(['auth', 'role:admin'])->name('admindashboard');


Route::resource('product',ProductController::class)->middleware('auth');






Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


// cart

Route::middleware('auth')->group(function () {

    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');

    Route::post('/cart/add/{product}', [CartController::class, 'store'])->name('cart.store');

    Route::post('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');

    Route::delete('/cart/remove/{id}', [CartController::class, 'destroy'])->name('cart.destroy');

    Route::post('/cart/increase/{id}', 
        [CartController::class, 'increase']
    )->name('cart.increase');

    Route::post('/cart/decrease/{id}', 
        [CartController::class, 'decrease']
    )->name('cart.decrease');

    });

    // Show product list (cart list page)
    Route::get('/cartlist', [CartController::class, 'cartlist'])->name('cartlist');
     Route::post('/cart/add/{product}', [CartController::class, 'cartadd'])->name('addcart');

    // My cart page
    Route::get('/my-cart', [CartController::class, 'mycart'])->name('mycart');




   Route::middleware('auth')->group(function () {

    Route::get('/checkout', [CheckOutController::class, 'checkoutindex'])
        ->name('checkout.index');

    Route::post('/checkout/confirm', [CheckOutController::class, 'confirm'])
        ->name('checkout.confirm');

});

Route::get('/login', [OtpLoginController::class, 'showMobileForm'])->name('login');
Route::post('/send-otp', [OtpLoginController::class, 'sendOtp'])->name('send.otp');
Route::get('/verify-otp', [OtpLoginController::class, 'showOtpForm'])->name('verify.otp');
Route::post('/verify-otp', [OtpLoginController::class, 'verifyOtp']);

Route::post('/email/send-otp', [EmailOtpLoginController::class, 'sendEmailOtp'])
    ->name('email.send.otp');

Route::get('/email/verify-otp', [EmailOtpLoginController::class, 'showOtpForm'])
    ->name('email.otp.verify');

Route::post('/email/verify-otp', [EmailOtpLoginController::class, 'verifyOtp'])
    ->name('email.verify.otp');

    Route::middleware('auth')->group(function () {

    Route::post('/favorites/{product}', [FavoriteController::class, 'store'])
        ->name('favorites.store');

    Route::get('/favorites', [FavoriteController::class, 'index'])
        ->name('favorites.index');

    Route::delete('/favorites/{product}', [FavoriteController::class, 'destroy'])
        ->name('favorites.destroy');
});

Route::post('/favorites/toggle/{product}', 
    [FavoriteController::class, 'toggle']
)->name('favorites.toggle')->middleware('auth');

require __DIR__.'/auth.php';
