<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    
    public function index()
    {
        $userId = Auth::user()->id;
        //dump($username);
        $tickets = Auth::user()->tickets()->get(); // Placeholder for total tickets, replace with actual logic
        $ticketTotal = count($tickets);
        return view('dashboard', ['tickets' => $tickets, 'totalTickets' => $ticketTotal]);
    }
}
