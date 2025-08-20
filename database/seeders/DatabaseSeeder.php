<?php

namespace Database\Seeders;

use App\Enums\TaskStatus;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::firstOrCreate(
            ['email' => 'demo@example.com'],
            ['name' => 'Demo', 'password' => Hash::make('password')]
        );

        $project = Project::create([
            'user_id' => $user->id,
            'name' => 'Proyecto Demo',
            'description' => 'Proyecto inicial con tareas',
        ]);

        Task::create([
            'project_id' => $project->id,
            'title' => 'Investigar requerimientos',
            'status' => TaskStatus::PENDING,
        ]);

        Task::create([
            'project_id' => $project->id,
            'title' => 'Configurar entorno',
            'status' => TaskStatus::IN_PROGRESS,
        ]);
    }
}