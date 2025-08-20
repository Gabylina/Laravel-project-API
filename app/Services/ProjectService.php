<?php

namespace App\Services;

use App\Events\ProjectCreated;
use App\Models\Project;
use App\Models\User;

class ProjectService
{
    public function listFor(User $user)
    {
        return Project::query()
            ->where('user_id', $user->id)
            ->withCount('tasks')
            ->latest()
            ->paginate(10);
    }

    public function createFor(User $user, array $data): Project
    {
        $project = Project::create([
            'user_id' => $user->id,
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
        ]);

        ProjectCreated::dispatch($project);
        return $project->fresh();
    }

    public function update(Project $project, array $data): Project
    {
        $project->update($data);
        return $project->fresh();
    }
}