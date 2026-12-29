<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ListingController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ListingController::class, 'index'])->name('home');
Route::get('/filter', [ListingController::class, 'filter'])->name('filter');
Route::get('/category/{category}', [ListingController::class, 'byCategory'])->name('category');
Route::get('/city/{city}', [ListingController::class, 'byCity'])->name('city');
Route::get('/city/{city}/category/{category}', [ListingController::class, 'byCityCategory'])->name('city.category');

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/my-listings', [ListingController::class, 'mine'])->name('listings.mine');
    Route::resource('listings', ListingController::class)->except(['index', 'show']);
});

Route::get('/listings/{listing}', [ListingController::class, 'show'])
    ->whereNumber('listing')->name('listings.show');
