<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WelcomeController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\MerchandiseController;

// Event CRUD
Route::resource('events', EventController::class);
// (opsional) alias menu "Event" kamu bisa arahkan ke events.index


//Gallery CRUD
Route::resource('galleries', GalleryController::class);

// // Merchandise CRUD
Route::resource('merchandises', MerchandiseController::class);

Route::get('/', [WelcomeController::class, 'index'])->name('welcome');
