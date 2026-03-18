<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ticket;
use Illuminate\Support\Facades\Auth;

class TicketsController extends Controller
{
    public function index()
    {
        $ticketslist = Auth::user()->tickets()->get();
        
        //dd($ticketslist); // Replace with actual database retrieval logic
        return view('tickets.index', ['ticketslist' => $ticketslist]);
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
            'facturable' => 'required|in:included,facturable',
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
        $ticket = Ticket::findOrFail($id);
        
        return view('tickets.show', ['ticket' => $ticket]);
    }

    public function edit($id)
    {
        $ticket = Ticket::findOrFail($id);
        return view('tickets.edit', ['ticket' => $ticket]);
    }

    public function update(Request $request, $id) {
        $ticket = Ticket::findOrFail($id);
            ;

        $validatedData = request()->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'priority' => 'required|in:low,medium,high',
            'status' => 'required|in:open,in_progress,closed',
            'facturable' => 'required|in:included,facturable',
        ]);
        $ticket->update($validatedData);

        return redirect()->route('tickets.show', ['id' => $ticket->id]);
    }
}
