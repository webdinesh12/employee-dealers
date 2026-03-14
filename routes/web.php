<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Employee\DealerController;
use App\Http\Controllers\HomeController;
use App\Http\Middleware\CheckDealerLoggedIn;
use App\Http\Middleware\CheckLoggedIn;
use App\Http\Middleware\IsLoggedIn;
use Illuminate\Support\Facades\Route;

Route::get('/csrf-token', function () {
    return response()->json(['token' => csrf_token()]);
});

Route::controller(AuthController::class)->middleware(IsLoggedIn::class)->group(function () {
    Route::get('/register', 'register')->name('register');
    Route::post('/register', 'doRegister');
    Route::get('/login', 'login')->name('login');
    Route::post('/login', 'doLogin');
});

Route::middleware(CheckLoggedIn::class)->group(function () {
    Route::controller(HomeController::class)->group(function () {
        Route::get('/me', 'me')->name('me');
        Route::get('/logout', 'logout')->name('logout');
        Route::get('/', 'index')->name('index');
        Route::post('/edit-profile', 'editProfile');
        Route::post('/save-address', 'saveAddress');
    });

    Route::middleware(CheckDealerLoggedIn::class)->controller(DealerController::class)->group(function () {
        Route::get('/dealers', 'index')->name('dealers');
        Route::get('/dealers-list', 'dealersList')->name('list');
        Route::get('/edit-dealer/{id}', 'editDealer');
        Route::post('/update-dealer', 'doEditDealer');
    });
});