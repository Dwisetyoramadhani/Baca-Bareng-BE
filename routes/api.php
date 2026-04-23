<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\GenreController;
use App\Http\Controllers\RestoreBookController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/auth/register', [AuthController::class, 'register']);
Route::post('/auth/login', [AuthController::class, 'login']);
Route::post('/auth/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');


Route::resource('/genres', GenreController::class)->middleware('auth:sanctum');
Route::resource('/books', BookController::class)->middleware('auth:sanctum');
Route::post('/books/import', [BookController::class, 'importBook'])->middleware('auth:sanctum');

Route::get('/trash', [RestoreBookController::class, 'getTrash'])->middleware('auth:sanctum');
Route::post('/restore/{id}', [RestoreBookController::class, 'restore'])->middleware('auth:sanctum');
Route::get('/force-delete/{id}', [RestoreBookController::class, 'restore'])->middleware('auth:sanctum');
