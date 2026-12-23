<?php

use App\Http\Controllers\QueueController;
use Illuminate\Support\Facades\Route;

Route::prefix('queue')->group(function () {
    Route::get('/', [QueueController::class, 'snapshot']);
    Route::post('/tickets', [QueueController::class, 'issue']);
    Route::post('/call-next', [QueueController::class, 'callNext']);
    Route::post('/tickets/{ticketNumber}/done', [QueueController::class, 'markDone']);
    // TODO: Add skip route and auth:sanctum middleware for counter staff actions
});
