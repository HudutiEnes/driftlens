<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ResourceController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index']);
Route::get('/resources', [ResourceController::class, 'index'])->name('resources.index');

Route::get('/resources/create', [ResourceController::class, 'create']);
Route::post('/resources', [ResourceController::class, 'store'])->name('resources.store');
