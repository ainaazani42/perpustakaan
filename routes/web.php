<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;
use App\Http\Controllers\PeminjamanController;


Route::get('/', function () {
    return view('Hello');
});

Route::get('/books', [BookController::class, 'index']);
Route::get('/peminjamans', [PeminjamanController::class, 'index']);

