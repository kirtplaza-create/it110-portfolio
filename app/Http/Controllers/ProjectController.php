<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProjectRequest;
use App\Http\Requests\UpdateProjectRequest;
use App\Models\Project;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ProjectController extends Controller
{
    public function index(): Response
    {
        $projects = Project::query()
            ->orderByDesc('featured')
            ->latest()
            ->get();

        return Inertia::render('Portfolio/Index', [
            'projects' => $projects,
        ]);
    }

    public function manage(Request $request): Response
    {
        abort_unless($request->user()?->id === 1, 403);

        $projects = Project::query()
            ->latest()
            ->get();

        return Inertia::render('Projects/Manage', [
            'projects' => $projects,
        ]);
    }

    public function store(StoreProjectRequest $request): RedirectResponse
    {
        Project::create($request->validated());

        return back()->with('toast', [
            'type' => 'success',
            'message' => 'Project added to portfolio.',
        ]);
    }

    public function update(UpdateProjectRequest $request, Project $project): RedirectResponse
    {
        $project->update($request->validated());

        return back()->with('toast', [
            'type' => 'success',
            'message' => 'Project updated.',
        ]);
    }

    public function destroy(Request $request, Project $project): RedirectResponse
    {
        abort_unless($request->user()?->id === 1, 403);

        $project->delete();

        return back()->with('toast', [
            'type' => 'success',
            'message' => 'Project removed.',
        ]);
    }
}
