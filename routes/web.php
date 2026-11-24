<?php

use App\Http\Controllers\HomeController;
use Cassandra\Index;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, "index"]);
