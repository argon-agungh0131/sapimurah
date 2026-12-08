<?php

use App\Http\Controllers\StorefrontController;
use Illuminate\Support\Facades\Route;

Route::get('/', [StorefrontController::class, 'index'])->name('home');
Route::get('/sapi/{slug}', [StorefrontController::class, 'show'])->name('cattle.show');
Route::get('/syarat-qurban', [StorefrontController::class, 'syarat'])->name('syarat-qurban');
Route::post('/pesan', [StorefrontController::class, 'previewOrder'])->name('order.preview');
