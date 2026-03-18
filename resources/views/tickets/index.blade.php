@extends('layout.nav')
@section('titre', "Tickets")
@section('content')
<div class="ticket-main-content">
            <header class="ticket-header-actions">
                <h1>Liste des Tickets</h1>
                <!--<a href="ticketsForm.php" class="btn-primary", id="newTicket">+ Nouveau Ticket</a>-->
                <a href="{{ route('tickets.create') }}"><button class="ticket-btn-primary" id="newTicket">+ Nouveau Ticket</button></a>
                <button class="ticket-btn-filter" id="facturableBtn">Facturable</button>
            </header>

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
                    <tbody>
                        
                        @foreach($ticketslist as $ticketObj)

                            <tr>
                                
                                <td><a href="{{route('tickets.show', ['id' => $ticketObj->id])}}"><strong>{{ trim($ticketObj->title) }}</strong></a></td>
                                <td><span class="ticket-badge {{ $ticketObj->status }}">{{ $ticketObj->status }}</span></td>
                                <td><span class="ticket-priority {{ $ticketObj->priority }}">{{ $ticketObj->priority }}</span></td>
                                <td><span class="ticket-tag-type {{ $ticketObj->facturable }}">{{ $ticketObj->facturable }}</span></td>
                                <td><span class="ticket-time-spent">{{$ticketObj->project->title}}</span></td>

                                <td>
                                    <form method="POST" action="{{ route('tickets.destroy', ['id' => $ticketObj->id]) }}">
                                        @csrf
                                        @method('DELETE')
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
@endsection