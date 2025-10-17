<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\UserController;


Route::prefix('/login')->group(function(){
    Route::get('/', [UserController::class, 'login']);
});

Route::get('/', [HomeController::class, 'index']);
Route::get('/gudang', [HomeController::class, 'warehouse']);
Route::get('/user', [UserController::class, 'register']);
Route::get('/product', [HomeController::class, 'product']);
Route::get('/put_away', [HomeController::class, 'putAway']);
