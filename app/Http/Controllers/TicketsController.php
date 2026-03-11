<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ticket;

class TicketsController extends Controller
{
    public function index() {
        $ticketslist = Ticket::getAllTickets(); // Replace with actual database retrieval logic
        return view('tickets', ['ticketslist' => $ticketslist]);
    }
    public function create() {
        $user_id = session('user_id');
        return view('tickets-form', ['user_id' => $user_id]);
    }
    public function store(Request $request) {
        // Validate the request data
        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'user_id' => 'required|integer',
        ]);

        // Here you would typically save the ticket to the database
        // For example:
        Ticket::create($validatedData);

        // Redirect back to the tickets list with a success message
        return redirect()->route('tickets')->with('success', 'Ticket created successfully!');
    }
    
}
