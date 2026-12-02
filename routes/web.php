<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('biodata');
})->name('home');