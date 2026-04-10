<?php

namespace App\Http\Controllers;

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
}
