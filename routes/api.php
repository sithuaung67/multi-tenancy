<?php

use Illuminate\Support\Facades\Route;

Route::middleware([\App\Http\Middleware\ApiTokenMiddleware::class, \App\Http\Middleware\TenantMiddleware::class])
->group(function () {
    // List all leads for the authenticated user's tenant
    Route::get('leads', [\App\Http\Controllers\LeadController::class, 'index'])->name('leads.index');
    // Create a new lead
    Route::post('leads', [\App\Http\Controllers\LeadController::class, 'store'])->name('leads.store');
    // Upload multiple files for a lead
    Route::post('leads/{lead}/media', [\App\Http\Controllers\MediaController::class, 'store'])->name('leads.media.store');
    // Streaming download (local) / S3 redirect
    Route::get('media/{media}', [\App\Http\Controllers\MediaController::class, 'show'])->name('media.show');
    // Optional: JSON metadata endpoint
    Route::get('media/{media}/info', [\App\Http\Controllers\MediaController::class, 'info'])->name('media.info');
});

