<?php

use App\Http\Controllers\Api\ModerationController;
use App\Http\Controllers\Api\SearchController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Search endpoints
Route::prefix('search')->group(function () {
    Route::get('/', [SearchController::class, 'search']);
    Route::get('/advanced', [SearchController::class, 'advancedSearch']);
});

// Moderation endpoints (role-gated)
Route::prefix('moderation')->middleware('auth:sanctum')->group(function () {
    Route::get('/recipes/pending', [ModerationController::class, 'pendingRecipes']);
    Route::get('/recipes', [ModerationController::class, 'allRecipes']);
    Route::post('/recipes/{recipe}/approve', [ModerationController::class, 'approveRecipe']);
    Route::post('/recipes/{recipe}/reject', [ModerationController::class, 'rejectRecipe']);
});

// JSON:API routes will be registered via the JSON:API package

