@extends('layout.nav')
@section('titre', "Projects")
@section('content')
<div class="ticket-main-content">
    <header class="ticket-header-actions">
        <h1>Liste des Projets</h1>
        <button class="ticket-btn-primary" id="newProject">+ Nouveau Projet</button>
    </header>

    <div class="ticket-card">
        <table class="ticket-data-table">
            <thead>
                <tr>
                    <th>Titre</th>
                    <th>Client</th>
                    <th>Nombre de ticket</th>
                </tr>
            </thead>
            <tbody>
                @foreach($projects as $project)
                    <tr>
                        <td>
                            <strong>
                                <a href="{{ route('projects.show', ['id' => $project->id]) }}">
                                    {{ $project->title }}
                                </a>
                            </strong>
                        </td>
                        <td>{{ $project->client }}</td>
                        <td>{{ $project->tickets()->count()}}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
