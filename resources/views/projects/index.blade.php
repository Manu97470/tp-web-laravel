@extends('layout.nav')
@section('titre', "Projects")
@section('content')
<div class="ui-page">
    <header class="ui-page-header ui-page-header-inline">
        <h1>Liste des Projets</h1>
        <button id="newProject" class="ui-button" type="button">+ Nouveau Projet</button>
    </header>

    <dialog class="ui-dialog" id="create-project-modal">
        <form class="ui-form ui-dialog-card" id="create-project-form" action="{{ route('api.projects.store') }}">
            <h2>Nouveau projet</h2>

            <div class="ui-form-group">
                <label for="project-title">Titre</label>
                <input type="text" id="project-title" name="title" required>
            </div>

            <div class="ui-form-group">
                <label for="project-client">Client</label>
                <input type="text" id="project-client" name="client" required>
            </div>

            <div class="ui-form-group">
                <label for="project-description">Description</label>
                <textarea id="project-description" name="description" required></textarea>
            </div>

            <p class="ui-form-message" id="create-project-message" hidden></p>

            <div class="ui-form-actions">
                <button class="ui-button ui-button-secondary" type="button" id="close-project-modal">Fermer</button>
                <button class="ui-button" type="submit">Creer</button>
            </div>
        </form>
    </dialog>

    <div class="ui-table-card">
        <table class="ui-table">
            <thead>
                <tr>
                    <th>Titre</th>
                    <th>Client</th>
                    <th>Nombre de ticket</th>
                </tr>
            </thead>
            <tbody id="projects-table-body">
                @foreach($projects as $project)
                    <tr>
                        <td>
                            <a class="ui-link" href="{{ route('projects.show', ['id' => $project->id]) }}">
                                {{ $project->title }}
                            </a>
                        </td>
                        <td>{{ $project->client }}</td>
                        <td>{{ $project->tickets()->count()}}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
<script src="{{ asset('js/create-project-modal.js') }}" defer></script>
@endsection
