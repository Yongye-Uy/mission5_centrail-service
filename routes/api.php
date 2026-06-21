<?php
use App\Http\Controllers\Api\CacheController;
use Illuminate\Support\Facades\Route;

Route::post('/refresh-all', [CacheController::class, 'refreshAll']);
Route::post('/refresh-products', [CacheController::class, 'refreshProducts']);
Route::post('/refresh-categories', [CacheController::class, 'refreshCategories']);
Route::post('/clear-all', [CacheController::class, 'clearAll']);   