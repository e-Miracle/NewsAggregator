<?php

use App\Http\Controllers\Api\ArticleController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\SourceController;
use App\Http\Controllers\Api\UserPreferenceController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->name('v1.')->group(function () {
    Route::get('articles', [ArticleController::class, 'index'])->name('articles.index');
    Route::get('articles/{article}', [ArticleController::class, 'show'])->name('articles.show');

    Route::get('sources', [SourceController::class, 'index'])->name('sources.index');
    Route::get('sources/{source}', [SourceController::class, 'show'])->name('sources.show');

    Route::get('categories', [CategoryController::class, 'index'])->name('categories.index');
    Route::get('categories/{category}', [CategoryController::class, 'show'])->name('categories.show');

    Route::get('preferences', [UserPreferenceController::class, 'show'])->name('preferences.show');
    Route::put('preferences', [UserPreferenceController::class, 'update'])->name('preferences.update');
});
