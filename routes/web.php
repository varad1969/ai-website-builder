<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BusinessController;

Route::get('/', [BusinessController::class, 'create']);
Route::get('/businesses/create', [BusinessController::class, 'create']);
Route::post('/businesses', [BusinessController::class, 'store']);
Route::get('/businesses/{business}', [BusinessController::class, 'show']);
Route::post('/businesses/{business}/generate', [BusinessController::class, 'generate']);
Route::get('/businesses/{business}/preview', [BusinessController::class, 'preview']);
Route::post('/businesses/{business}/publish', [BusinessController::class, 'publish']);
Route::get('/sites/{slug}', [BusinessController::class, 'publicSite']);
Route::post('/businesses/{business}/sections/{section}', [BusinessController::class, 'updateSection']);
Route::post('/businesses/{business}/sections/{section}/regenerate', [BusinessController::class, 'regenerateSection']);