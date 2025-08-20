<?php

namespace App\Http\Middleware;

use App\Models\Project;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureProjectOwner
{
    public function handle(Request $request, Closure $next): Response
    {
        $projectId = $request->route('project');
        $project = Project::findOrFail($projectId);

        if ($project->user_id !== $request->user()->id) {
            abort(403, 'No autorizado.');
        }
        $request->attributes->set('project', $project);
        return $next($request);
    }
}