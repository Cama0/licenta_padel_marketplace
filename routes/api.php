<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BrandController;
use App\Http\Controllers\Api\BuybackController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\EvaluationController;
use App\Http\Controllers\Api\PadelRacketController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\RacketAdvisorController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rute Publice (fără autentificare)
|--------------------------------------------------------------------------
*/

// Autentificare
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Produse (magazin)
Route::get('/products', [ProductController::class, 'index']);
Route::get('/products/{slug}', [ProductController::class, 'show']);

// Branduri și Categorii
Route::get('/brands', [BrandController::class, 'index']);
Route::get('/brands/{brand}', [BrandController::class, 'show']);
Route::get('/categories', [CategoryController::class, 'index']);
Route::get('/categories/{category}', [CategoryController::class, 'show']);

// Rachete padel (pentru formularul buyback)
Route::get('/padel-rackets', [PadelRacketController::class, 'index']);
Route::get('/padel-rackets/{padelRacket}', [PadelRacketController::class, 'show']);

// Criterii evaluare (pentru formularul buyback)
Route::get('/evaluation-criteria', [EvaluationController::class, 'index']);

// Calcul preț buyback (public - fără cont)
Route::post('/buyback/calculate-price', [BuybackController::class, 'calculatePrice']);

// Agent recomandare rachete (public)
Route::get('/advisor/filter-options', [RacketAdvisorController::class, 'getFilterOptions']);
Route::post('/advisor/recommend', [RacketAdvisorController::class, 'recommend']);

/*
|--------------------------------------------------------------------------
| Rute Autentificate (necesită token Sanctum)
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')->group(function () {
    // Profil utilizator
    Route::get('/user', [AuthController::class, 'user']);
    Route::post('/logout', [AuthController::class, 'logout']);

    // Buyback - submit cerere și vizualizare cereri proprii
    Route::post('/buyback/requests', [BuybackController::class, 'store']);
    Route::get('/buyback/my-requests', [BuybackController::class, 'myRequests']);
});

/*
|--------------------------------------------------------------------------
| Rute Admin (necesită autentificare + rol admin)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth:sanctum', 'admin'])->prefix('admin')->group(function () {
    // Produse
    Route::get('/products', [ProductController::class, 'adminIndex']);
    Route::post('/products', [ProductController::class, 'store']);
    Route::put('/products/{product}', [ProductController::class, 'update']);
    Route::delete('/products/{product}', [ProductController::class, 'destroy']);

    // Branduri
    Route::post('/brands', [BrandController::class, 'store']);
    Route::put('/brands/{brand}', [BrandController::class, 'update']);
    Route::delete('/brands/{brand}', [BrandController::class, 'destroy']);

    // Categorii
    Route::post('/categories', [CategoryController::class, 'store']);
    Route::put('/categories/{category}', [CategoryController::class, 'update']);
    Route::delete('/categories/{category}', [CategoryController::class, 'destroy']);

    // Rachete padel
    Route::get('/padel-rackets', [PadelRacketController::class, 'adminIndex']);
    Route::post('/padel-rackets', [PadelRacketController::class, 'store']);
    Route::put('/padel-rackets/{padelRacket}', [PadelRacketController::class, 'update']);
    Route::delete('/padel-rackets/{padelRacket}', [PadelRacketController::class, 'destroy']);

    // Criterii evaluare
    Route::get('/evaluation-criteria', [EvaluationController::class, 'adminIndex']);
    Route::post('/evaluation-criteria', [EvaluationController::class, 'storeCriterion']);
    Route::put('/evaluation-criteria/{criterion}', [EvaluationController::class, 'updateCriterion']);
    Route::delete('/evaluation-criteria/{criterion}', [EvaluationController::class, 'destroyCriterion']);

    // Opțiuni evaluare
    Route::post('/evaluation-criteria/{criterion}/options', [EvaluationController::class, 'storeOption']);
    Route::put('/evaluation-options/{option}', [EvaluationController::class, 'updateOption']);
    Route::delete('/evaluation-options/{option}', [EvaluationController::class, 'destroyOption']);

    // Cereri buyback
    Route::get('/buyback-requests', [BuybackController::class, 'adminIndex']);
    Route::get('/buyback-requests/{buybackRequest}', [BuybackController::class, 'adminShow']);
    Route::put('/buyback-requests/{buybackRequest}', [BuybackController::class, 'adminUpdate']);
});
