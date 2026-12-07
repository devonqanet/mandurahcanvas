<?php

use App\Http\Controllers\Api\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');
Route::get('/', function () {
    return response()->json([
        'status'  => 200,
        'message' => 'Hello world!'
    ]);
});

// LOGIN & LOGOUT
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/refresh', [AuthController::class, 'refresh']);

Route::middleware('jwt')->group(function () {

    Route::post('/userdetail', [AuthController::class, 'getUser']);
    Route::put('/user', [AuthController::class, 'updateUser']);
    Route::post('/refreshtoken', [AuthController::class, 'refreshToken']);

    // ROLE-BASED ROUTES
    Route::middleware('jwt:admin')->get('/admin/dashboard', function () {
        return response()->json(['message' => 'Welcome Admin']);
    });

    Route::middleware('jwt:driver')->get('/driver/dashboard', function () {
        return response()->json(['message' => 'Welcome Driver']);
    });

    Route::middleware('jwt:customer')->get('/customer/dashboard', function () {
        return response()->json(['message' => 'Welcome Customer']);
    });

    Route::post('/logout', [AuthController::class, 'logout']);
});

