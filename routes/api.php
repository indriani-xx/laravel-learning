<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AiController;

Route::get('/testing-api', function(){
    return response()->json([
        "message" => "API Berhasil Diakses"
    ]);
});

// AIzaSyDfUDW_tOT2UN_hGNt8xIxvNShT9IDu14Q
// AIzaSyBcUXkt1vokox93VMZo8gouuPepvH2LkhM
// AIzaSyBdcoI8nTm6jcrk20n-To7zmk8pEyfuhZM

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');

Route::get('/health-check', function () {
    return response()->json([
        'status' => 'success',
        'message' => 'Laravel API is running'
    ]);
});

Route::prefix('ai')->group(function () {
    Route::post('/summarize', [AiController::class, 'summarize']);
});