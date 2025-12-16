<?php

use App\Http\Controllers\UserController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('pages.auth.login');
});

// SEMUA HARUS LOGIN
Route::middleware(['auth'])->group(function () {

    /**
     * DASHBOARD
     * /home = General Dashboard
     */
    Route::get('/home', function () {
        return view('pages.dashboard');
    })->name('home');

    /**
     * ALIAS:
     * supaya menu "General Dashboard"
     * tetap bisa diarahkan ke /home
     */
    Route::get('/dashboard-general-dashboard', function () {
        return redirect()->route('home');
    });

    /**
     * PROFILE
     */
    Route::get('/profile', function () {
        return view('profile.index');
    })->name('profile');

    Route::get('/profile/activities', function () {
        return view('profile.activities');
    })->name('profile.activities');

    Route::get('/profile/settings', function () {
        return view('profile.settings');
    })->name('profile.settings');

    /**
     * RESOURCE
     */
    Route::resource('user', UserController::class);
    Route::resource('product', ProductController::class);
    Route::resource('order', OrderController::class);
});
