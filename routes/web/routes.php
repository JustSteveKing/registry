<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;

Route::as('pages:')->group(static function (): void {
    Route::get('/', static fn() => view('pages.home'))->name('home');

    Route::prefix('auth')->as('auth:')->group(base_path(
        path: 'routes/web/auth.php',
    ));
    Route::prefix('oauth')->as('oauth:')->group(base_path(
        path: 'routes/web/oauth.php',
    ));
});
