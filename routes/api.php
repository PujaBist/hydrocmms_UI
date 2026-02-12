<?php

use App\Http\Controllers\Api\APIAuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\SyncController;

Route::post('/v1/auth', [APIAuthController::class, 'authenticate']);


Route::get('/v1/test', function () {
    return response()->json(['message' => 'Test successful']);
});
// These routes are automatically scoped to the tenant because of the domain
Route::middleware('auth:sanctum')->group(function () {
    Route::prefix('v1')->group(function () {
        Route::post('/upsync', [SyncController::class, 'upsync']);
        Route::get('/downsync', [SyncController::class, 'downsync']);
        Route::post('/downsync/ack', [SyncController::class, 'downsyncAck']);
    });
});
