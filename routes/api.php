<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ContactController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Api\PageController;
/*
| Yahan pe tum apne API routes define karte ho.
| Ye routes "api" middleware group ke andar load hote hain.
|
*/

// Authenticated user route (default)
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Contact form API route
Route::post('/contact', [ContactController::class, 'store']);
Route::get('/contact', [ContactController::class, 'index']); // ✅ GET for fetch


Route::post('/register', [AuthController::class, 'apiRegister']);
Route::post('/login', [AuthController::class, 'apiLogin']);
Route::post('/logout', [AuthController::class, 'apiLogout']);


// GET APIs
Route::get('/users', [AuthController::class, 'getUsers']);        // saare users
Route::get('/users/{id}', [AuthController::class, 'getUser']);    // ek user by id
Route::get('/me', [AuthController::class, 'currentUser']);        // currently logged in user


//delete user
Route::delete('/users/{id}', [AuthController::class, 'deleteUser']);

//put
//(PUT pe Laravel form-data ko ignore kar deta hai).
Route::put('/users/{id}', [AuthController::class, 'updateUser']);


//forgt
Route::post('/forgot-password', [AuthController::class, 'forgotPassword']);
Route::post('/reset-password', [AuthController::class, 'resetPassword']);