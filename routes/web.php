<?php

use App\Http\Controllers\ContentGenerationController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ProductController::class, 'index'])->name('dashboard');

Route::resource('products', ProductController::class)->only(['index', 'store']);

Route::post('/products/{product}/generate-content', [ContentGenerationController::class, 'store'])
    ->name('products.generate-content');

Route::get('/content-generations/{contentGeneration}/status', [ContentGenerationController::class, 'show'])
    ->name('content-generations.status');