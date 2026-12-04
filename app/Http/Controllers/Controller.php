<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GuruController;

Route::get('/', function () {
    return view('dashboard');
});

Route::get('/', function () {
    return view('dashboard');
});

Route::get('/', [GuruController::class, 'index']);

Route::get('/', function () {
    return view('profil');
});