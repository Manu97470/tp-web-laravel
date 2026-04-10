<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\Ticket;
use Illuminate\Database\Seeder;

class ProjectUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Project::query()->each(function (Project $project) {
            $project->users()->detach();
        });

        Ticket::with('users')->get()->each(function (Ticket $ticket) {
            if (! $ticket->project_id) {
                return;
            }

            $userIds = $ticket->users->pluck('id')->all();

            if (empty($userIds)) {
                return;
            }

            $project = Project::find($ticket->project_id);

            if (! $project) {
                return;
            }

            $project->users()->syncWithoutDetaching($userIds);
        });
    }
}
