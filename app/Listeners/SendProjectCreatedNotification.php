<?php

namespace App\Listeners;

use App\Events\ProjectCreated;
use App\Notifications\ProjectCreatedNotification;

class SendProjectCreatedNotification
{
    public function handle(ProjectCreated $event): void
    {
        $event->project->owner->notify(new ProjectCreatedNotification($event->project));
    }
}