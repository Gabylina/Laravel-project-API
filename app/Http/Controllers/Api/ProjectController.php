<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Project\StoreProjectRequest;
use App\Http\Requests\Project\UpdateProjectRequest;
use App\Models\Project;
use App\Services\ProjectService;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function __construct(private ProjectService $service) {}

    public function index(Request $request)
    {
        return response()->json($this->service->listFor($request->user()));
    }

    public function store(StoreProjectRequest $request)
    {
        $project = $this->service->createFor($request->user(), $request->validated());
        return response()->json($project, 201);
    }

    public function show($id)
    {
        $project = Project::with('tasks')->findOrFail($id);
        $this->authorizeOwner($project);
        return response()->json($project);
    }

    public function update(UpdateProjectRequest $request, $id)
    {
        $project = Project::findOrFail($id);
        $this->authorizeOwner($project);
        $updated = $this->service->update($project, $request->validated());
        return response()->json($updated);
    }

    public function destroy($id)
    {
        $project = Project::findOrFail($id);
        $this->authorizeOwner($project);
        $project->delete();
        return response()->json([], 204);
    }

    private function authorizeOwner(Project $project): void
    {
        if (auth()->id() !== $project->user_id) {
            abort(403, 'No autorizado.');
        }
    }
}