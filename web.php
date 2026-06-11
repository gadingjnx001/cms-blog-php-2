<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VisitorController;

Route::get('/', [VisitorController::class, 'index'])->name('home');

Route::get('/kategori/{id}', [VisitorController::class, 'kategori'])
    ->name('kategori');

Route::get('/artikel/{id}', [VisitorController::class, 'detail'])
    ->name('artikel.detail');