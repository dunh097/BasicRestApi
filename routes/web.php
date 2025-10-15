<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\UserController; // Jangan lupa import controller

Route::get('/', function () {
    return view('welcome');
});

