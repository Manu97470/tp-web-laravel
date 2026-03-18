<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Ticket;

class TicketSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tickets = [
            [
                'title' => 'Impossible de se connecter',
                'description' => 'L’utilisateur reçoit un message d’erreur lors de la connexion.',
                'priority' => 'high',
                'status' => 'open',
                'facturable' => 'non',
            ],
            [
                'title' => 'Bug affichage page dashboard',
                'description' => 'Le tableau de bord ne se charge pas correctement sur mobile.',
                'priority' => 'medium',
                'status' => 'in_progress',
                'facturable' => 'oui',
            ],
            [
                'title' => 'Ajout filtre date sur tickets',
                'description' => 'Demande d’ajout du filtre par date dans la liste des tickets.',
                'priority' => 'low',
                'status' => 'closed',
                'facturable' => 'non',
            ],
        ];

        foreach ($tickets as $ticket) {
            Ticket::create($ticket);
        }
    }
}
