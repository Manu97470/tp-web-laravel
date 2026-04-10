<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ticket;
use Illuminate\Support\Facades\Auth;

class TicketsController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $ticketslist = $user->tickets()->with('project')->get();
        $projects = $user->projects()->get();

        //dd($ticketslist); // Replace with actual database retrieval logic
        return view('tickets.index', [
            'ticketslist' => $ticketslist,
            'projects' => $projects,
        ]);
    }
    public function create()
    {
        return view('tickets.create');
    }
    public function store(Request $request)
    {

        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'priority' => 'required|in:low,medium,high',
            'status' => 'required|in:open,in_progress,closed',
            'facturable' => 'required|boolean',
        ]);
        $userId = Auth::user()->id;
        $ticket = Ticket::create($validatedData);
        $ticket->users()->attach($userId);
        // Here you would typically save the ticket to the database
        // For example:
        // Ticket::create($validatedData);

        // Redirect back to the tickets list with a success message
        return redirect()->route('tickets.index');
    }

    public function destroy($id)
    {
        $ticket = Ticket::findOrFail($id);
        $ticket->users()->detach(Auth::user()->id);

        return redirect()->route('tickets.index');
    }

    public function show($id)
    {
        $ticket = Ticket::with('users')->findOrFail($id);

        return view('tickets.show', ['ticket' => $ticket]);
    }

    public function edit($id)
    {
        $ticket = Ticket::findOrFail($id);
        return view('tickets.edit', ['ticket' => $ticket]);
    }

    public function update(Request $request, $id)
    {
        $ticket = Ticket::findOrFail($id);;

        $validatedData = request()->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'priority' => 'required|in:low,medium,high',
            'status' => 'required|in:open,in_progress,closed',
            'facturable' => 'required|boolean',
        ]);
        $ticket->update($validatedData);

        return redirect()->route('tickets.show', ['id' => $ticket->id]);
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
            'description' => 'required|string',
            'project_id' => 'required|integer|exists:projects,id',
            'priority' => 'required|in:low,medium,high',
            'facturable' => 'required|boolean',
        ]);

        $project = $user->projects()->where('projects.id', $validatedData['project_id'])->first();

        if (! $project) {
            return response()->json([
                'message' => 'Le projet selectionne n appartient pas a cet utilisateur.',
            ], 422);
        }

        $ticket = Ticket::create([
            'title' => $validatedData['title'],
            'description' => $validatedData['description'],
            'priority' => $validatedData['priority'],
            'status' => 'open',
            'facturable' => $validatedData['facturable'],
            'project_id' => $project->id,
        ]);

        $ticket->users()->attach($user->id);

        return response()->json([
            'message' => 'Ticket cree avec succes.',
            'ticket' => $ticket,
        ], 201);
    }

    public function indexApi(Request $request)
    {
        $user = Auth::user();

        if (! $user) {
            return response()->json([
                'message' => 'Utilisateur non authentifie.',
            ], 401);
        }

        $ticketsQuery = $user->tickets()->with('project');

        if ($request->has('project_id')) {
            $projectId = $request->query('project_id');

            if (is_numeric($projectId)) {
                $project = $user->projects()->where('projects.id', (int) $projectId)->first();

                if (! $project) {
                    return response()->json([
                        'message' => 'Projet introuvable.',
                    ], 404);
                }

                $ticketsQuery = $project->tickets()->with('project');
            }
        }

        if ($request->has('facturable')) {
            $facturableValue = $request->query('facturable');

            if ($facturableValue === '1' || $facturableValue === '0') {
                $ticketsQuery->where('facturable', $facturableValue === '1');
            }
        }

        if ($request->has('status')) {
            $statusValue = $request->query('status');

            if ($statusValue === 'open' || $statusValue === 'closed') {
                $ticketsQuery->where('status', $statusValue);
            }
        }

        if ($request->has('priority')) {
            $priorityValue = $request->query('priority');

            if ($priorityValue === 'low' || $priorityValue === 'medium' || $priorityValue === 'high') {
                $ticketsQuery->where('priority', $priorityValue);
            }
        }

        $tickets = $ticketsQuery->get()->map(function ($ticket) use ($user) {
            return [
                'id' => $ticket->id,
                'title' => $ticket->title,
                'description' => $ticket->description,
                'priority' => $ticket->priority,
                'status' => $ticket->status,
                'facturable' => $ticket->facturable,
                'project' => $ticket->project ? [
                    'id' => $ticket->project->id,
                    'title' => $ticket->project->title,
                ] : null,
                'has_access' => $ticket->users()->where('users.id', $user->id)->exists(),
                'users_count' => $ticket->users()->count(),
            ];
        });

        return response()->json([
            'tickets' => $tickets,
        ]);
    }

    public function updateApi(Request $request, $id)
    {
        $user = Auth::user();

        if (! $user) {
            return response()->json([
                'message' => 'Utilisateur non authentifie.',
            ], 401);
        }

        $ticket = $user->tickets()->where('tickets.id', $id)->first();

        if (! $ticket) {
            return response()->json([
                'message' => 'Ticket introuvable.',
            ], 404);
        }

        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'priority' => 'required|in:low,medium,high',
            'status' => 'required|in:open,in_progress,closed',
            'facturable' => 'required|boolean',
        ]);

        $ticket->update($validatedData);

        return response()->json([
            'message' => 'Ticket modifie avec succes.',
            'ticket' => $ticket,
        ]);
    }

    public function joinApi($id)
    {
        $user = Auth::user();

        if (! $user) {
            return response()->json([
                'message' => 'Utilisateur non authentifie.',
            ], 401);
        }

        $ticket = Ticket::with('project')->find($id);

        if (! $ticket) {
            return response()->json([
                'message' => 'Ticket introuvable.',
            ], 404);
        }

        $project = $user->projects()->where('projects.id', $ticket->project_id)->first();

        if (! $project) {
            return response()->json([
                'message' => 'Vous ne pouvez pas rejoindre un ticket hors de vos projets.',
            ], 403);
        }

        if ($ticket->status === 'closed') {
            return response()->json([
                'message' => 'Impossible de rejoindre un ticket ferme.',
            ], 403);
        }

        $alreadyJoined = $ticket->users()->where('users.id', $user->id)->exists();

        if (! $alreadyJoined) {
            $ticket->users()->attach($user->id);
        }

        return response()->json([
            'message' => $alreadyJoined
                ? 'Vous etes deja associe a ce ticket.'
                : 'Ticket rejoint avec succes.',
            'ticket' => [
                'id' => $ticket->id,
                'has_access' => true,
            ],
        ]);
    }

    public function deleteApi($id)
    {
        $user = Auth::user();

        if (! $user) {
            return response()->json([
                'message' => 'Utilisateur non authentifie.',
            ], 401);
        }

        $ticket = $user->tickets()->where('tickets.id', $id)->first();

        if (! $ticket) {
            return response()->json([
                'message' => 'Ticket introuvable.',
            ], 404);
        }

        $ticket->users()->detach($user->id);

        return response()->json([
            'message' => 'Ticket supprime avec succes.',
        ]);
    }

    public function removeFromProjectApi($id)
    {
        $user = Auth::user();

        if (! $user) {
            return response()->json([
                'message' => 'Utilisateur non authentifie.',
            ], 401);
        }

        $ticket = Ticket::find($id);

        if (! $ticket) {
            return response()->json([
                'message' => 'Ticket introuvable.',
            ], 404);
        }

        $project = $user->projects()->where('projects.id', $ticket->project_id)->first();

        if (! $project) {
            return response()->json([
                'message' => 'Vous ne pouvez pas supprimer ce ticket de ce projet.',
            ], 403);
        }

        if ($ticket->users()->count() > 0) {
            return response()->json([
                'message' => 'On ne peut pas supprimer ce ticket du projet car il y a un users associes a ce ticket.',
            ], 422);
        }

        $ticket->delete();

        return response()->json([
            'message' => 'Ticket supprime du projet avec succes.',
        ]);
    }
}
