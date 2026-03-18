<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\SurveyMetadataController;
use App\Http\Controllers\TenantVendorController;

    Route::get('/surveys/{encodedId}/metadata', [SurveyMetadataController::class, 'show']);
    Route::post('/tenant-vendor/test-connection', [TenantVendorController::class, 'testConnection']);
