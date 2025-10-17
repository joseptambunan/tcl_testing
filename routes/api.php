<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\MasterController;

Route::prefix('/')->group(function(){
    Route::post('/login', [UserController::class, 'login']);
    Route::get('/profile', [UserController::class, 'profile']);
    Route::get('/modules', [UserController::class, 'modules']);
    Route::post('/register', [UserController::class, 'register']);
    Route::post('/logout', [UserController::class, 'logout']);
    Route::get('/users', [UserController::class, 'users']);
});


Route::prefix('/warehouse')->group(function(){
    Route::post('/', [MasterController::class, 'submitWarehouse']);
    Route::get('/', [MasterController::class, 'getWarehouse']);
});

Route::prefix('/location')->group(function(){
    Route::post('/', [MasterController::class, 'submitLocation']);
    Route::get('/', [MasterController::class, 'getLocation']);
});

Route::prefix('/product')->group(function(){
    Route::post('/', [MasterController::class, 'submitProduct']);
    Route::get('/', [MasterController::class, 'getProduct']);
    Route::get('/location', [MasterController::class, 'getLocationAssist']);
    Route::post('/confirm', [MasterController::class, 'confirmProduct']);
    Route::post('/stock', [MasterController::class, 'stock']);
    Route::get('/stock', [MasterController::class, 'getAllStock']);
    Route::get('/all', [MasterController::class, 'getAllProduct']);
});
?>
