<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    
    public function index()
    {
        $username = Auth::user()->name;
        //dump($username);
        $ticketTotal = 10; // Placeholder for total tickets, replace with actual logic
        
        return view('dashboard', ['username' => $username, 'totalTickets' => $ticketTotal]);
    }
}
