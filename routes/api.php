<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\DonationController; // <-- ASEGÚRATE DE TENER ESTA LÍNEA

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::get('/test', function () {
    return response()->json(['message' => '¡Hola desde la API de Laravel!']);
});

// VVV AÑADE ESTA NUEVA RUTA VVV
Route::get('/test-auth', [DonationController::class, 'testAuthentication']);
Route::post('/make-donation', [DonationController::class, 'processNewDonation']);