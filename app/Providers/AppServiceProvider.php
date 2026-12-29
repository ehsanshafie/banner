<?php

declare(strict_types=1);

namespace App\Providers;

use App\Support\Nlp\TaskIntentParser;
use App\Support\Search\TaskSearchService;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(TaskIntentParser::class);
        $this->app->singleton(TaskSearchService::class);
    }

    public function boot(): void
    {
        //
    }
}
