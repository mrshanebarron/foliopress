<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/shop', [PageController::class, 'shop'])->name('shop');
Route::get('/shop/{slug}', [PageController::class, 'book'])->name('book');
Route::get('/lab', [PageController::class, 'lab'])->name('lab');
Route::get('/lab/{slug}', [PageController::class, 'event'])->name('event');
Route::get('/services', [PageController::class, 'services'])->name('services');
Route::get('/podcast', [PageController::class, 'podcast'])->name('podcast');
Route::get('/podcast/{slug}', [PageController::class, 'episode'])->name('episode');
Route::get('/library', [PageController::class, 'library'])->name('library');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
