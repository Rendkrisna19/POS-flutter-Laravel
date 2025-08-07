<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
// PASTIKAN NAMESPACE-NYA LENGKAP SEPERTI INI
use App\Http\Controllers\API\AuthController; 
use App\Http\Controllers\API\MenuController;
use App\Http\Controllers\API\TransactionController;
/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// Rute ini harus menunjuk ke AuthController yang benar
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
    
    Route::get('/menus', [MenuController::class, 'index']);
     Route::post('/transactions', [TransactionController::class, 'store']);
});
