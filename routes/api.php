<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\EmailController;
use App\Http\Controllers\GeneralController;
use App\Http\Controllers\QuoteController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\SliderController;
use App\Http\Controllers\VendorController;
use App\Http\Controllers\Api\FactController;
use App\Http\Controllers\ContactSettingsController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\PortfolioCategoryController;
use App\Http\Controllers\NavController;
use App\Http\Controllers\MapController;
use Illuminate\Http\Request;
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

// Public routes
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/list', [UserController::class, 'index'])->middleware('auth:sanctum');

// Public slider route for frontend
Route::get('/slider/public', [SliderController::class, 'publicIndex']);

// Public search route
Route::get('search', [SearchController::class, 'index']);

// Public map locations for contact page
Route::get('/maps/public/locations', [MapController::class, 'publicLocations']);
Route::apiResource('portfolio-categories', PortfolioCategoryController::class)
    ->middleware('auth:sanctum');

// Authentication protected routes
Route::middleware('auth:sanctum')->group(function () {
    // Resource routes
    Route::apiResource('about', AboutController::class);
    Route::apiResource('service', ServiceController::class);
    Route::apiResource('team', TeamController::class);
    Route::apiResource('slider', SliderController::class);
    Route::apiResource('vendor', VendorController::class);
    Route::apiResource('review', ReviewController::class);
    Route::apiResource('quote', QuoteController::class);
    Route::apiResource('contact', ContactController::class);
    Route::apiResource('blog', BlogController::class);
    Route::apiResource('com', CommentController::class);
    Route::apiResource('gn', GeneralController::class);
    Route::apiResource('email', EmailController::class);
    Route::apiResource('facts', FactController::class);
    Route::apiResource('contact-settings', ContactSettingsController::class);
    Route::apiResource('portfolio', PortfolioController::class);
    Route::apiResource('navbar-settings', NavController::class);

    // Project routes
    Route::get('/projects', [ProjectController::class, 'index']);

    // Map routes with proper RESTful naming
    Route::prefix('maps')->group(function () {
        // Specific routes MUST come before parameterized routes
        Route::get('/active-locations', [MapController::class, 'activeLocations']); // For admin
        Route::patch('/sort-order', [MapController::class, 'updateSortOrder']); // Bulk sort update

        // RESTful resource routes (parameterized routes come last)
        Route::get('/', [MapController::class, 'index']);
        Route::post('/', [MapController::class, 'store']);
        Route::get('/{map}', [MapController::class, 'show']);
        Route::put('/{map}', [MapController::class, 'update']);
        Route::delete('/{map}', [MapController::class, 'destroy']);
        Route::patch('/{map}/toggle-status', [MapController::class, 'toggleStatus']);
    });
});
