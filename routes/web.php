<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('dashboard');
});

Route::get('/dg', function () {
    return view('dataguru');
});

Route::get('/mp', function () {
    return view('mapel');
});