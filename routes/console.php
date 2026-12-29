<?php

declare(strict_types=1);

/*
|--------------------------------------------------------------------------
| Console Routes
|--------------------------------------------------------------------------
| Scheduled commands are registered in App\Console\Kernel. Routes defined
| here are for ad-hoc artisan entries.
*/

use Illuminate\Support\Facades\Artisan;

Artisan::command('demo:seed', function () {
    $this->call('db:seed', ['--class' => 'DatabaseSeeder']);
})->describe('Seed کامل داده‌های دمو');
