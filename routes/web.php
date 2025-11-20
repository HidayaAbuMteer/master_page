<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('layouts.components.dashboard');
});
Route::get('/dashboard', function () {
    return view('layouts.components.dashboard');
})->name('dashboard');
