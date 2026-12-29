<?php

declare(strict_types=1);

return [

    /*
    |--------------------------------------------------------------------------
    | WIP limits per Kanban column
    |--------------------------------------------------------------------------
    | Optional work-in-progress limits. A value of 0 disables the limit for
    | that column. Set per-deployment or per-project if you extend the demo
    | with a project settings table.
    */

    'wip_limits' => [
        'todo' => 0,
        'in_progress' => 3,
        'review' => 2,
        'done' => 0,
    ],

];
