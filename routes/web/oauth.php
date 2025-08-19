<?php

declare(strict_types=1);

use App\Http\Controllers\Auth;
use Illuminate\Support\Facades\Route;


Route::prefix('github')->as('github:')->group(static function (): void {
    Route::get('redirect', [Auth\GitHubController::class, 'handleRedirect'])->name('redirect');
    Route::get('callback', [Auth\GitHubController::class, 'handleCallback'])->name('callback');
});
