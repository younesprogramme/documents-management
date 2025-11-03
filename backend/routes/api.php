<?php
use App\Http\Controllers\DocumentController;
use Illuminate\Support\Facades\Route;

// Route::middleware('auth:sanctum')->group(function () {
    Route::get('/documents',[DocumentController::class,'index']);
    Route::post('/documents',[DocumentController::class,'store']);
    Route::get('/documents/download/{id}',[DocumentController::class,'download']);
    Route::delete('/documents/{id}',[DocumentController::class,'destroy']);
// });
