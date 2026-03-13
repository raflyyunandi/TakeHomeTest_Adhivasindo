<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::prefix('auth')->group(function () {
    Route::post('/register', [\App\Http\Controllers\Api\AuthController::class, 'register']);
    Route::post('/login', [\App\Http\Controllers\Api\AuthController::class, 'login']);
    Route::post('/login-user', [\App\Http\Controllers\Api\AuthController::class, 'loginUser']);
    Route::post('/login-admin', [\App\Http\Controllers\Api\AuthController::class, 'loginAdmin']);
});

Route::middleware('auth:api')->group(function () {
    Route::get('/me', function (\Illuminate\Http\Request $request) {
        return response()->json([
            'data' => [
                'id' => $request->user()->id,
                'name' => $request->user()->name,
                'email' => $request->user()->email,
                'role' => $request->user()->role,
            ],
        ]);
    });

    Route::get('/user/books', [\App\Http\Controllers\Api\UserController::class, 'books']);
    Route::post('/user/borrow', [\App\Http\Controllers\Api\UserController::class, 'borrow']);
    Route::get('/user/loans', [\App\Http\Controllers\Api\UserController::class, 'loans']);
    Route::get('/user/publishers', [\App\Http\Controllers\Api\UserController::class, 'publishers']);
});

Route::middleware(['auth:api', 'admin'])->group(function () {
    Route::apiResource('penerbit', \App\Http\Controllers\Api\PenerbitController::class);
    Route::apiResource('buku', \App\Http\Controllers\Api\BukuController::class);
    Route::apiResource('pembaca', \App\Http\Controllers\Api\PembacaController::class);
    Route::apiResource('peminjaman', \App\Http\Controllers\Api\PeminjamanController::class);
});
