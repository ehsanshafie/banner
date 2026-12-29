<?php

declare(strict_types=1);

use App\Http\Controllers\SearchController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum'])->group(function () {
    Route::get('/search/tasks', [SearchController::class, 'tasks'])->name('api.search.tasks');
});
