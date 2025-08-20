<?php

namespace App\Http\Controllers\Api;

use App\Enums\TaskStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Task\StoreTaskRequest;
use App\Http\Requests\Task\UpdateTaskRequest;
use App\Models\Project;
use App\Models\Task;
use App\Services\TaskService;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function __construct(private TaskService $service) {}

    public function index(Request $request, $projectId)
    {
        $project = Project::findOrFail($projectId);
        $this->authorizeOwner($project);
        return response()->json($this->service->list($project));
    }

    public function store(StoreTaskRequest $request, $projectId)
    {
        $project = Project::findOrFail($projectId);
        $this->authorizeOwner($project);
        $task = $this->service->create($project, $request->validated());
        return response()->json($task, 201);
    }

    public function show($projectId, $taskId)
    {
        $project = Project::findOrFail($projectId);
        $this->authorizeOwner($project);
        $task = Task::where('project_id', $projectId)->findOrFail($taskId);
        return response()->json($task);
    }

    public function update(UpdateTaskRequest $request, $projectId, $taskId)
    {
        $project = Project::findOrFail($projectId);
        $this->authorizeOwner($project);
        $task = Task::where('project_id', $projectId)->findOrFail($taskId);
        $updated = $this->service->update($task, $request->validated());
        return response()->json($updated);
    }

    public function destroy($projectId, $taskId)
    {
        $project = Project::findOrFail($projectId);
        $this->authorizeOwner($project);
        $task = Task::where('project_id', $projectId)->findOrFail($taskId);
        $task->delete();
        return response()->json([], 204);
    }

    public function changeStatus(Request $request, $projectId, $taskId)
    {
        $request->validate([
            'status' => 'required|in:'.implode(',', array_column(TaskStatus::cases(), 'value')),
        ]);

        $project = Project::findOrFail($projectId);
        $this->authorizeOwner($project);
        $task = Task::where('project_id', $projectId)->findOrFail($taskId);
        $updated = $this->service->update($task, ['status' => $request->input('status')]);
        return response()->json($updated);
    }

    private function authorizeOwner(Project $project): void
    {
        if (auth()->id() !== $project->user_id) {
            abort(403, 'No autorizado.');
        }
    }
}