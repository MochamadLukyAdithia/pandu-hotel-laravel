<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/rooms', function () {
    return view('room');
})->name('rooms');
Route::get('/contact', function () {
    return view('contact');
})->name('contact');
