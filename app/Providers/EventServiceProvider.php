<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    /** @var array<class-string, array<int, class-string>> */
    protected $listen = [
        \App\Events\ProjectCreated::class => [
            \App\Listeners\SendProjectCreatedNotification::class,
        ],
        \App\Events\TaskStatusUpdated::class => [
            \App\Listeners\SendTaskStatusNotification::class,
        ],
    ];
}
