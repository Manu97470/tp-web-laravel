<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $username = session('username');
        //dump($username);
        $ticketTotal = 10; // Placeholder for total tickets, replace with actual logic
        
        return view('dashboard', ['username' => $username, 'totalTickets' => $ticketTotal]);
    }
}
