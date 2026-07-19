<?php

use App\Http\Controllers\Api\TrackingApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::get('/tracking/{tracking_id}', [TrackingApiController::class, 'show']);
