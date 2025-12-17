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

// SEMUA ROUTE DI BAWAH INI WAJIB LOGIN
Route::middleware(['auth'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | DASHBOARD
    |--------------------------------------------------------------------------
    | General Dashboard diarahkan ke /home
    */
    Route::get('/home', function () {
        return view('pages.dashboard');
    })->name('home');

    // Alias untuk menu lama di sidebar
    Route::get('/dashboard-general-dashboard', function () {
        return redirect()->route('home');
    })->name('dashboard.general');

    /*
    |--------------------------------------------------------------------------
    | PROFILE
    |--------------------------------------------------------------------------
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

    /*
    |--------------------------------------------------------------------------
    | RESOURCE
    |--------------------------------------------------------------------------
    */
    Route::resource('user', UserController::class);
    Route::resource('product', ProductController::class);
    Route::resource('order', OrderController::class);
});
