<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    private static $tickets = [];
    public function create(array $data) {
        // Here you would typically save the ticket to the database
        // For example:
        // return self::create($data);
        self::$tickets[] = $data; // This is just a placeholder, replace with actual database logic
        return $data; // Return the created ticket data, replace with actual database logic
    }

    public static function getAllTickets() {
        // Here you would typically retrieve all tickets from the database
        // For example:
        // return self::all();
        // Note: Consider using Eloquent's built-in all() method instead
        return self::$tickets; // This is just a placeholder, replace with actual database logic
    }
}
