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
                'project_id' => 0,
            ],
            [
                'title' => 'Bug affichage page dashboard',
                'description' => 'Le tableau de bord ne se charge pas correctement sur mobile.',
                'priority' => 'medium',
                'status' => 'in_progress',
                'facturable' => 'oui',
                'project_id' => 0,

            ],
            [
                'title' => 'Ajout filtre date sur tickets',
                'description' => 'Demande d’ajout du filtre par date dans la liste des tickets.',
                'priority' => 'low',
                'status' => 'closed',
                'facturable' => 'non',
                'project_id' => 0,
            ],
            [
                'title' => 'j\'ai plus d\'inspi',
                'description' => 'Demaune desci',
                'priority' => 'low',
                'status' => 'closed',
                'facturable' => 'oui',
                'project_id' => 0,
            ],
            [
                'title' => 'ticket 5',
                'description' => 'desc ticket 5',
                'priority' => 'high',
                'status' => 'open',
                'facturable' => 'non',
                'project_id' => 0,
            ],
        ];
        $i = 0;
        foreach ($tickets as $ticket) {
            $ticket['project_id'] = ($i % 3) + 1;
            $new_ticket = Ticket::create($ticket);
            $new_ticket->users()->attach(($i % 2) + 11);



            // $ticket->project()->attach(($i % 3));

            $i++;
        }
    }
}
