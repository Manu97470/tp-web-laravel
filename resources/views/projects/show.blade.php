@extends('layout.nav')
@section('titre', "Détails du Projet")
@section('content')
<div class="ui-page">
    <header class="ui-page-header">
        <h1>{{ $project->title }}</h1>
        <p class="ui-muted-text"><strong>ID du projet :</strong> {{ $project->id }}</p>
    </header>

    <nav class="ui-tabs" aria-label="Onglets du projet">
        <button
            class="ui-tab-button is-active"
            type="button"
            data-project-tab-button="details"
            aria-selected="true"
        >
            Details
        </button>
        <button
            class="ui-tab-button"
            type="button"
            data-project-tab-button="tickets"
            data-project-id="{{ $project->id }}"
            data-api-url="{{ route('api.tickets.index') }}"
            aria-selected="false"
        >
            Tickets
        </button>
    </nav>

    <section class="ui-section ui-tab-panel is-active" data-project-tab-panel="details">
        <h2>Informations générales</h2>
        <p class="ui-info-line">
            <strong>Client :</strong>
            {{ $project->client ?: 'Non renseigné' }}
        </p>
        <p class="ui-info-line">
            <strong>Description :</strong>
            {{ $project->description ?: 'Aucune description disponible.' }}
        </p>

        <h2>Statistiques</h2>
        <div class="ui-stats-grid">
            <div class="ui-stat-card">
                <h3>{{ $project->tickets()->count() }}</h3>
                <p>Tickets</p>
            </div>
            <div class="ui-stat-card">
                <h3>{{ $project->users()->count() }}</h3>
                <p>Collaborateurs</p>
            </div>
        </div>
    </section>

    <section class="ui-section ui-tab-panel" data-project-tab-panel="tickets">
        <p class="ui-form-message" id="project-tickets-message" hidden></p>
        <div class="ui-table-card">
        <table class="ui-table">
            <thead>
                <tr>
                    <th>Titre</th>
                    <th>Statut</th>
                    <th>Priorite</th>
                    <th>Type</th>
                    <th>Nombre collaborateur</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody
                id="project-tickets-list"
                data-api-join-url-template="{{ route('api.tickets.join', ['id' => '__TICKET_ID__']) }}"
                data-api-remove-url-template="{{ route('api.tickets.remove-from-project', ['id' => '__TICKET_ID__']) }}"
            ></tbody>
        </table>
        </div>

        <dialog class="ui-dialog" id="project-ticket-modal">
            <div class="ui-dialog-card">
                <h3 id="project-ticket-modal-title"></h3>
                <p class="ui-info-line"><strong>Statut :</strong> <span id="project-ticket-modal-status"></span></p>
                <p class="ui-info-line"><strong>Priorite :</strong> <span id="project-ticket-modal-priority"></span></p>
                <p class="ui-info-line"><strong>Type :</strong> <span id="project-ticket-modal-facturable"></span></p>
                <p class="ui-info-line"><strong>Description :</strong></p>
                <p class="ui-muted-text" id="project-ticket-modal-description"></p>
                <button class="ui-button ui-button-secondary" type="button" id="close-project-ticket-modal">Fermer</button>
            </div>
        </dialog>
    </section>

    <nav class="ui-footer-actions">
        <a class="ui-button ui-button-secondary" href="{{ route('projects.index') }}">Retour a la liste des projets</a>
        <button
            class="ui-button ui-button-danger"
            type="button"
            id="leave-project-button"
            data-leave-project-url="{{ route('projects.leave', ['id' => $project->id]) }}"
            data-redirect-url="{{ route('projects.index') }}"
            style="margin-left: auto;"
        >
            Quitter le projet
        </button>
    </nav>
</div>
<script src="{{ asset('js/project-tickets.js') }}" defer></script>
<script src="{{ asset('js/project-ticket-join.js') }}" defer></script>
<script src="{{ asset('js/leave-project.js') }}" defer></script>
@endsection
