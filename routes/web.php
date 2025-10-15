<?php


use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/about', function () {
    return view('about'); // Pastikan Anda memiliki file about.blade.php di folder resources/views
});