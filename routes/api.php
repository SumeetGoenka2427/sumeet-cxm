<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\SurveyMetadataController;


    Route::get('/surveys/{encodedId}/metadata', [SurveyMetadataController::class, 'show']);
