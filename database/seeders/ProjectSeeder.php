<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Project;

class ProjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $projects = [
            [
                'title' => 'Site vitrine artisan local',
                'description' => 'Creation d un site vitrine pour presenter les services et les realisations.',
                'client' => 'Atelier Dupont',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Application de suivi des commandes',
                'description' => 'Developpement d une application interne pour suivre les commandes en temps reel.',
                'client' => 'LogiTrans',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Refonte du portail RH',
                'description' => 'Modernisation du portail RH avec un espace employe et gestion des conges.',
                'client' => 'Nova RH',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];
        
        foreach ($projects as $index => $project) {
            $new_project = Project::create($project);

            if ($index === 1) {
                $new_project->users()->attach([11, 12]);
                continue;
            }

            $new_project->users()->attach(11);
        }
    }
}
