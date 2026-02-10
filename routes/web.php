<?php


use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/register');
});

Route::view('/login', 'login')->name('login');
Route::view('/register', 'register');

Route::view('/map', 'map')->name('map');
