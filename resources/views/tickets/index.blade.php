@extends('layout.nav')
@section('titre', "Tickets")
@section('content')
<div class="ticket-main-content">
            <header class="ticket-header-actions">
                <h1>Liste des Tickets</h1>
                <button type="button" class="ticket-btn-primary" id="newTicket" onclick="document.getElementById('create-ticket-modal').showModal()">+ Nouveau Ticket</button>
                <select class="ticket-btn-filter" id="facturableFilter">
                    <option value="all">Type</option>
                    <option value="facturable">Facturable</option>
                    <option value="included">Inclus</option>
                </select>
                <select class="ticket-btn-filter" id="priorityFilter">
                    <option value="all">Priorité</option>
                    <option value="low">Basse</option>
                    <option value="medium">Moyenne</option>
                    <option value="high">Haute</option>
                </select>
                <select class="ticket-btn-filter" id="statusFilter">
                    <option value="all">Statut</option>
                    <option value="open">Open</option>
                    <option value="closed">Closed</option>
                </select>
                <button type="button" class="ticket-btn-filter" id="resetFiltersBtn">Reset</button>
                
            </header>

            <dialog id="create-ticket-modal">
                <form id="create-ticket-form" action="{{ route('api.tickets.store') }}">
                    <h2>Nouveau ticket</h2>

                    <div>
                        <label for="ticket-title">Titre</label>
                        <input type="text" id="ticket-title" name="title" required>
                    </div>

                    <div>
                        <label for="ticket-description">Description</label>
                        <textarea id="ticket-description" name="description" required></textarea>
                    </div>

                    <div>
                        <label for="ticket-project">Projet</label>
                        <select id="ticket-project" name="project_id" required>
                            <option value="">Choisir un projet</option>
                            @foreach ($projects as $project)
                                <option value="{{ $project->id }}">{{ $project->title }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="ticket-priority">Priorite</label>
                        <select id="ticket-priority" name="priority" required>
                            <option value="low">Low</option>
                            <option value="medium">Medium</option>
                            <option value="high">High</option>
                        </select>
                    </div>

                    <div>
                        <label for="ticket-facturable">Facturable</label>
                        <select id="ticket-facturable" name="facturable" required>
                            <option value="1">Oui</option>
                            <option value="0">Non</option>
                        </select>
                    </div>

                    <p id="create-ticket-message" hidden></p>

                    <div>
                        <button type="button" id="close-ticket-modal">Fermer</button>
                        <button type="submit">Creer</button>
                    </div>
                </form>
            </dialog>

            <div class="ticket-card">
                <table class="ticket-data-table">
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
                                
                                <td><a href="{{route('tickets.show', ['id' => $ticketObj->id])}}"><strong>{{ trim($ticketObj->title) }}</strong></a></td>
                                <td><span class="ticket-badge {{ $ticketObj->status }}">{{ $ticketObj->status }}</span></td>
                                <td><span class="ticket-priority {{ $ticketObj->priority }}">{{ $ticketObj->priority }}</span></td>
                                <td><span class="ticket-tag-type {{ $ticketObj->facturable ? 'facturable' : 'included' }}">{{ $ticketObj->facturable ? 'Facturable' : 'Inclus' }}</span></td>
                                <td><span class="ticket-time-spent">{{$ticketObj->project->title}}</span></td>

                                <td>
                                    <form method="POST" {{-- action="{{ route('tickets.destroy', ['id' => $ticketObj->id]) }}" --}}data-api-delete-url="{{ route('api.tickets.destroy', ['id' => $ticketObj->id]) }}">
                                        @csrf
                                        @method('DELETE')
                                        <input type="hidden" name="ticket-id" value="{{ $ticketObj->id }}">
                                        <button type="submit" class="ticket-btn-delete">Supprimer</button>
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
