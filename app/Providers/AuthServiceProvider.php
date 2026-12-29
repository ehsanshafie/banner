<?php

declare(strict_types=1);

namespace App\Providers;

use App\Policies\ProjectPolicy;
use App\Policies\TaskPolicy;
use App\Policies\TodoPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        ProjectPolicy::class => 'App\Models\Project',
        TaskPolicy::class => 'App\Models\Task',
        TodoPolicy::class => 'App\Models\Todo',
    ];

    public function boot(): void
    {
        //
    }
}
