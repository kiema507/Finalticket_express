<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MoovMoneyController;
use App\Http\Controllers\SankMoneyController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
| Ces routes sont chargées sans le middleware session/CSRF
*/

// Routes Moov Money
Route::prefix('moov')->group(function () {
    Route::get('/test', function() {
        return response()->json(['message' => 'Moov Money API is working']);
    });
    
    Route::post('/test-post', function() {
        return response()->json(['message' => 'POST simple is working']);
    });
    
    Route::post('/test-controller', [MoovMoneyController::class, 'testMethod']);
    
    // OTP en 2 étapes
    Route::post('/request-otp', [MoovMoneyController::class, 'requestOtp']);   // Étape 1: Envoyer OTP au client
    Route::post('/confirm-otp', [MoovMoneyController::class, 'confirmOtp']);   // Étape 2: Valider avec OTP
    
    // Anciennes routes (gardées pour compatibilité)
    Route::post('/ussdpush', [MoovMoneyController::class, 'ussdPayment']);
    Route::post('/otp-payment', [MoovMoneyController::class, 'otpPayment']);
    Route::post('/transfer', [MoovMoneyController::class, 'transfer']);
    Route::post('/check-status', [MoovMoneyController::class, 'checkStatus']);
});

// Routes SankMoney
Route::prefix('sankmoney')->group(function () {
    Route::post('/init', [SankMoneyController::class, 'init']);
    Route::post('/confirm', [SankMoneyController::class, 'confirm']);
    Route::get('/balance', [SankMoneyController::class, 'balance']);
    Route::get('/transactions', [SankMoneyController::class, 'transactions']);
});
