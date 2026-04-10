@extends('layout.nav')
@section('titre', "Détails du Projet")
@section('content')
<div>
    <header>
        <h1>{{ $project->title }}</h1>
        <p><strong>ID du projet :</strong> {{ $project->id }}</p>
    </header>

    <nav>
        <button type="button" data-project-tab-button="details">Details</button>
        <button
            type="button"
            data-project-tab-button="tickets"
            data-project-id="{{ $project->id }}"
            data-api-url="{{ route('api.tickets.index') }}"
        >
            Tickets
        </button>
    </nav>

    <section data-project-tab-panel="details">
        <h2>Informations générales</h2>
        <p>
            <strong>Client :</strong>
            {{ $project->client ?: 'Non renseigné' }}
        </p>
        <p>
            <strong>Description :</strong>
            {{ $project->description ?: 'Aucune description disponible.' }}
        </p>

        <h2>Statistiques</h2>
        <ul>
            <li><strong>Nombre de tickets :</strong> {{ $project->tickets()->count() }}</li>
            <li><strong>Nombre de collaborateurs :</strong> {{ $project->users()->count() }}</li>
        </ul>
    </section>

    <section data-project-tab-panel="tickets" hidden>
        <h2>Tickets lies au projet</h2>
        <p id="project-tickets-message" hidden></p>
        <table>
            <thead>
                <tr>
                    <th>Titre</th>
                    <th>Statut</th>
                    <th>Priorite</th>
                    <th>Type</th>
                </tr>
            </thead>
            <tbody id="project-tickets-list"></tbody>
        </table>
    </section>

    <nav>
        <a href="{{ route('projects.index') }}">Retour a la liste des projets</a>
    </nav>
</div>
<script src="{{ asset('js/project-tickets.js') }}" defer></script>
@endsection
