<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class ProjectsController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $projects = $user ? $user->projects()->get() : collect();

        return view('projects.index', [
            'projects' => $projects,
        ]);
    }

    public function show(int $id)
    {
        $user = Auth::user();

        if (!$user) {
            throw new NotFoundHttpException();
        }

        $project = $user->projects()->where('projects.id', $id)->firstOrFail();

        return view('projects.show', [
            'project' => $project,
        ]);
    }

    public function leave(int $id)
    {
        $user = Auth::user();

        if (! $user) {
            throw new NotFoundHttpException();
        }

        $project = $user->projects()->where('projects.id', $id)->firstOrFail();

        $ticketIds = $project->tickets()->pluck('tickets.id');

        if ($ticketIds->isNotEmpty()) {
            $user->tickets()->detach($ticketIds);
        }

        $user->projects()->detach($project->id);

        return response()->json([
            'message' => 'Projet quitte avec succes.',
            'redirect_url' => route('projects.index'),
        ]);
    }

    public function storeApi(Request $request)
    {
        $user = Auth::user();

        if (! $user) {
            return response()->json([
                'message' => 'Utilisateur non authentifie.',
            ], 401);
        }

        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'client' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        $project = Project::create($validatedData);
        $project->users()->attach($user->id);

        return response()->json([
            'message' => 'Projet cree avec succes.',
            'project' => [
                'id' => $project->id,
                'title' => $project->title,
                'client' => $project->client,
                'tickets_count' => 0,
                'show_url' => route('projects.show', ['id' => $project->id]),
            ],
        ], 201);
    }
}
