<?php

use App\Http\Controllers\BoardingHouseController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CityController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/find', [BoardingHouseController::class, 'findHouse'])->name('find-house');
Route::get('/find-results', [BoardingHouseController::class, 'findResults'])->name('find-results');
Route::get('/kos/{slug}', [BoardingHouseController::class, 'show'])->name('kost.show');
Route::get('/kos/{slug}/rooms', [BoardingHouseController::class, 'rooms'])->name('kost.rooms');



Route::get('/check-booking', [BookingController::class, 'check'])->name('check-booking');

Route::get('/category/{slug}', [CategoryController::class, 'show'])->name('category-show');


Route::get('/city/{slug}', [CityController::class, 'show'])->name('city-show');