@extends('layout.nav')
@section('titre', "Détails du Ticket")
@section('content')
<div class="ticket-details-main-ticket-content">
            <h1 class="ticket-details-header-with-actions">
                {{ $ticket->title }}
                <form method="POST" action="{{route('tickets.destroy',['id' => $ticket->id])}}" data-api-delete-url="{{ route('api.tickets.destroy', ['id' => $ticket->id]) }}">
                    @csrf
                    @method('DELETE')
                    <input type="hidden" name="id" value="{{ $ticket->id }}">
                    <button type="submit" class="ticket-details-btn-delete-ticket">Supprimer le ticket</button>
                </form>
               <a href="{{ route('tickets.edit', ['id' => $ticket->id]) }}" class="ticket-details-btn-edit-ticket">Modifier le ticket</a>
            </h1>
            <div class="ticket-details-ticket">
                <div class="ticket-details-ticket-header">
                    <span class="ticket-details-badge info">Statut : {{ $ticket->status }}</span>
                    <span class="ticket-details-priority high">Priorité : {{ $ticket->priority }}</span>
                </div>

                <div class="ticket-details-ticket-body">
                    <div class="ticket-details-description-section">
                        <h3>Description</h3>
                        <p>{{ $ticket->description }}</p>
                    </div>

                    <div class="ticket-details-details-grid">
                        <p><strong>Type :</strong> <span class="ticket-details-tag-type billable">{{ $ticket->facturable ? 'Oui' : 'Non' }}</span></p>
                        <p><strong>Temps estimé :</strong>  ?></p>
                        <p><strong>Temps écoulé :</strong> 4 jours</p>
                    </div>

                    <div class="ticket-details-team-section">
                        <h3>Collaborateurs</h3>
                    
                        
                    </div>
                </div>
            </div>
</div>
<script src="{{ asset('js/delete-ticket.js') }}" defer></script>
