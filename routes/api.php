<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\UserController; 

// GET /users -> index()
// POST /users -> store()
// GET /users/{id} -> show()
// PUT/PATCH /users/{id} -> update()
// DELETE /users/{id} -> destroy()
Route::apiResource('users', UserController::class);