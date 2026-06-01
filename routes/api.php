<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\JobMatchingApiController;
use App\Http\Controllers\Api\SkillApiController;
use App\Http\Controllers\Api\UserApiController;

Route::middleware('auth:sanctum')->group(function () {
    // User API
    Route::get('profile', [UserApiController::class, 'profile']);
    Route::get('analytics', [UserApiController::class, 'analytics']);

    // Job Matching API
    Route::get('jobs/{job}/match-score', [JobMatchingApiController::class, 'calculateMatch']);
    Route::get('jobs/{job}/matches', [JobMatchingApiController::class, 'jobMatches']);
    Route::get('jobs/{job}/qualified-matches', [JobMatchingApiController::class, 'qualifiedMatches']);
    Route::get('user-matches', [JobMatchingApiController::class, 'userMatches']);

    // Skills API
    Route::get('skills', [SkillApiController::class, 'index']);
    Route::post('skills', [SkillApiController::class, 'store']);
    Route::get('skills/search', [SkillApiController::class, 'search']);
});
