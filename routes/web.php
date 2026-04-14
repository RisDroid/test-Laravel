<?php

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index']);
Route::get('/blog', [HomeController::class, 'blog']);
Route::get('/contact us', [HomeController::class, 'contact']);
Route::get('/about', [HomeController::class, 'about']);
Route::get('/products', [HomeController::class, 'products']);
