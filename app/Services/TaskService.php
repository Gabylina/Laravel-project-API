<?php

namespace App\Services;

use App\Enums\TaskStatus;
use App\Events\TaskStatusUpdated;
use App\Models\Project;
use App\Models\Task;

class TaskService
{
    public function list(Project $project)
    {
        return $project->tasks()->with('assignee:id,name,email')->latest()->paginate(10);
    }

    public function create(Project $project, array $data): Task
    {
        $task = $project->tasks()->create([
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'assigned_to' => $data['assigned_to'] ?? null,
            'status' => TaskStatus::PENDING,
        ]);

        return $task->fresh();
    }

    public function update(Task $task, array $data): Task
    {
        $old = $task->status;
        $task->update($data);

        if (array_key_exists('status', $data) && $old !== $task->status) {
            TaskStatusUpdated::dispatch($task);
        }
        return $task->fresh();
    }
}