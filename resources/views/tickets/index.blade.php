@extends('layout.nav')
@section('titre', "Tickets")
@section('content')
<div class="ui-page">
            <header class="ui-page-header ui-page-header-inline">
                <h1>Liste des Tickets</h1>
                <div class="ui-inline-actions">
                <button class="ui-button" type="button" id="newTicket" onclick="document.getElementById('create-ticket-modal').showModal()">+ Nouveau Ticket</button>
                <select class="ui-select" id="facturableFilter">
                    <option value="all">Type</option>
                    <option value="facturable">Facturable</option>
                    <option value="included">Inclus</option>
                </select>
                <select class="ui-select" id="priorityFilter">
                    <option value="all">Priorité</option>
                    <option value="low">Basse</option>
                    <option value="medium">Moyenne</option>
                    <option value="high">Haute</option>
                </select>
                <select class="ui-select" id="statusFilter">
                    <option value="all">Statut</option>
                    <option value="open">Open</option>
                    <option value="closed">Closed</option>
                </select>
                <button class="ui-button ui-button-secondary" type="button" id="resetFiltersBtn">Reset</button>
                </div>
                
            </header>

            <dialog class="ui-dialog" id="create-ticket-modal">
                <form class="ui-form ui-dialog-card" id="create-ticket-form" action="{{ route('api.tickets.store') }}">
                    <h2>Nouveau ticket</h2>

                    <div class="ui-form-group">
                        <label for="ticket-title">Titre</label>
                        <input type="text" id="ticket-title" name="title" required>
                    </div>

                    <div class="ui-form-group">
                        <label for="ticket-description">Description</label>
                        <textarea id="ticket-description" name="description" required></textarea>
                    </div>

                    <div class="ui-form-group">
                        <label for="ticket-project">Projet</label>
                        <select id="ticket-project" name="project_id" required>
                            <option value="">Choisir un projet</option>
                            @foreach ($projects as $project)
                                <option value="{{ $project->id }}">{{ $project->title }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="ui-form-group">
                        <label for="ticket-priority">Priorite</label>
                        <select id="ticket-priority" name="priority" required>
                            <option value="low">Low</option>
                            <option value="medium">Medium</option>
                            <option value="high">High</option>
                        </select>
                    </div>

                    <div class="ui-form-group">
                        <label for="ticket-facturable">Facturable</label>
                        <select id="ticket-facturable" name="facturable" required>
                            <option value="1">Oui</option>
                            <option value="0">Non</option>
                        </select>
                    </div>

                    <p class="ui-form-message" id="create-ticket-message" hidden></p>

                    <div class="ui-form-actions">
                        <button class="ui-button ui-button-secondary" type="button" id="close-ticket-modal">Fermer</button>
                        <button class="ui-button" type="submit">Creer</button>
                    </div>
                </form>
            </dialog>

            <div class="ui-table-card">
                <table class="ui-table">
                    <thead>
                        <tr>
                            <th>Titre</th>
                            <th>Statut</th>
                            <th>Priorité</th>
                            <th>Type</th>
                            <th>Projet</th>
                            <th>Actions</th>

                        </tr>
                    </thead>
                    <tbody id="tickets-table-body" data-fetch-url="{{ route('api.tickets.index') }}">
                        
                        @foreach($ticketslist as $ticketObj)

                            <tr data-ticket-id="{{ $ticketObj->id }}">
                                
                                <td><a class="ui-link" href="{{route('tickets.show', ['id' => $ticketObj->id])}}">{{ trim($ticketObj->title) }}</a></td>
                                <td><span class="ui-badge">{{ $ticketObj->status }}</span></td>
                                <td><span class="ui-badge ui-badge-secondary">{{ $ticketObj->priority }}</span></td>
                                <td><span class="ui-badge ui-badge-light">{{ $ticketObj->facturable ? 'Facturable' : 'Inclus' }}</span></td>
                                <td><span class="ui-muted-text">{{$ticketObj->project->title}}</span></td>

                                <td>
                                    <form method="POST" {{-- action="{{ route('tickets.destroy', ['id' => $ticketObj->id]) }}" --}}data-api-delete-url="{{ route('api.tickets.destroy', ['id' => $ticketObj->id]) }}">
                                        @csrf
                                        @method('DELETE')
                                        <input type="hidden" name="ticket-id" value="{{ $ticketObj->id }}">
                                        <button class="ui-button ui-button-danger" type="submit">Supprimer</button>
                                    </form>
                                </td>
                            </tr>

                        @endforeach
                        
                        <!--    
                    <tr>
                            <td><a href="ticket-detail.php"><strong>ticket 1</strong></a></td>
                            <td><span class="ticket-badge warning">En cours</span></td>
                            <td><span class="ticket-priority high">Haute</span></td>
                            <td><span class="ticket-tag-type free">Facturable</span></td>
                            <td><span class="ticket-time-spent">4h 30m</span></td>
                            <td> <button class="ticket-btn-delete">Supprimer</button> </td>
                        </tr>
                        <tr>
                            <td><strong>ticket 2</strong></td>
                            <td><span class="ticket-badge success">Terminé</span></td>
                            <td><span class="ticket-priority low">Basse</span></td>
                            <td><span class="ticket-tag-type billable">Inclus</span></td>
                            <td><span class="ticket-time-spent">4h 30m</span></td>
                            <td> <button class="ticket-btn-delete">Supprimer</button> </td>
                        </tr>
                        <tr>
                            <td><strong>ticket 3</strong></td>
                            <td><span class="ticket-badge info">Nouveau</span></td>
                            <td><span class="ticket-priority medium">Moyenne</span></td>
                            <td><span class="ticket-tag-type free">Inclus</span></td>
                            <td><span class="ticket-time-spent">4h 30m</span></td>
                            <td> <button class="ticket-btn-delete">Supprimer</button> </td>
                        </tr>
-->
                    </tbody>
                </table>
            </div>
        </div>
        <script src="{{ asset('js/create-ticket-modal.js') }}" defer></script>
        <script src="{{ asset('js/tickets-filter.js') }}" defer></script>
        <script src="{{ asset('js/delete-ticket.js') }}" defer></script>
@endsection
