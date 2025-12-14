<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\BookController;

Route::apiResource('categories', CategoryController::class);
Route::apiResource('books', BookController::class);
