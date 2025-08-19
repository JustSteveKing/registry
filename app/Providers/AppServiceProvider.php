<?php

declare(strict_types=1);

namespace App\Providers;

use App\View\Composers\UserComposer;
use Illuminate\Support\Facades;
use Illuminate\Support\ServiceProvider;

final class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Facades\View::composer(
            views: 'pages.*',
            callback: UserComposer::class,
        );
    }
}
