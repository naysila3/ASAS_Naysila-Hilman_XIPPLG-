<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('dashboard');
});


Route::get('/dataguru', function () {
    return view('dataguru');
});

Route::get('/profil', function () {
    return view('profil');
});