<?php

use App\Http\Controllers\SignupController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;

Route::get('/', function () {
    return view('home.index');
});
Route::get('/signup', [SignupController::class, 'create']);
Route::get('/login', [LoginController::class, 'login']);