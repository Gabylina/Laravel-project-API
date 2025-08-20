<?php

namespace App\Listeners;

use App\Events\TaskStatusUpdated;
use App\Notifications\TaskStatusChangedNotification;

class SendTaskStatusNotification
{
    public function handle(TaskStatusUpdated $event): void
    {
        $task = $event->task->load('project.owner');
        if ($task->assignee) {
            $task->assignee->notify(new TaskStatusChangedNotification($task));
        }
        $task->project->owner->notify(new TaskStatusChangedNotification($task));
    }
}