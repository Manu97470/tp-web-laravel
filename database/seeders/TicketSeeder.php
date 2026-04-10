<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Project;
use App\Models\Ticket;

class TicketSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $projectIds = Project::query()->pluck('id')->all();
        $ticketUserMap = [
            2 => [11, 12],
            3 => [11],
            4 => [11, 12],
            5 => [12],
        ];

        if (empty($projectIds)) {
            return;
        }

        $tickets = [
            [
                'title' => 'Impossible de se connecter',
                'description' => 'L’utilisateur reçoit un message d’erreur lors de la connexion.',
                'priority' => 'high',
                'status' => 'open',
                'facturable' => false,
            ],
            [
                'title' => 'Bug affichage page dashboard',
                'description' => 'Le tableau de bord ne se charge pas correctement sur mobile.',
                'priority' => 'medium',
                'status' => 'open',
                'facturable' => true,
            ],
            [
                'title' => 'Ajout filtre date sur tickets',
                'description' => 'Demande d’ajout du filtre par date dans la liste des tickets.',
                'priority' => 'low',
                'status' => 'closed',
                'facturable' => false,
            ],
            [
                'title' => 'j\'ai plus d\'inspi',
                'description' => 'Demaune desci',
                'priority' => 'low',
                'status' => 'closed',
                'facturable' => true,
            ],
            [
                'title' => 'ticket 5',
                'description' => 'desc ticket 5',
                'priority' => 'high',
                'status' => 'open',
                'facturable' => false,
            ],
        ];

        foreach ($tickets as $ticket) {
            $projectId = $projectIds[array_rand($projectIds)];
            $ticket['project_id'] = $projectId;
            $new_ticket = Ticket::create($ticket);

            if (array_key_exists($new_ticket->id, $ticketUserMap)) {
                $new_ticket->users()->attach($ticketUserMap[$new_ticket->id]);
            }
        }
    }
}
