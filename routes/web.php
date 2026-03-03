<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::post('/register-step', [UserController::class, 'store']);

Route::get('/vue', function () {
    return view('vue');
});