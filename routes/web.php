<?php

use App\Http\Controllers\ResourceController;
use Illuminate\Support\Facades\Route;

Route::get('/resources', [ResourceController::class, 'index'])->name('resources.index');

Route::get('/resources/create', [ResourceController::class, 'create'])->name('resources.create');
Route::post('/resources', [ResourceController::class, 'store'])->name('resources.store');

Route::get('/resources/{id}', [ResourceController::class, 'fetch_id'])->name('resources.show');
Route::get('/resources/{id}/edit', [ResourceController::class, 'edit'])->name('resources.edit');
Route::put('/resources/{resource}', [ResourceController::class, 'update'])->name('resources.update');
Route::delete('/resources/{id}', [ResourceController::class, 'destroy'])->name('resources.destroy');
