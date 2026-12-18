<?php

use App\Http\Controllers\Api\BukuApiController;
use Illuminate\Support\Facades\Route;

Route::get('/buku', [BukuApiController::class, 'index']);
Route::post('/buku', [BukuApiController::class, 'store']);
Route::put('/buku/update/{id}', [BukuApiController::class, 'update']);
Route::delete('/buku/destroy/{id}', [BukuApiController::class, 'destroy']);