@extends('layout.nav')
@section('titre', "Détails du Ticket")
@section('content')
<div>
            <h1>
                <span id="ticket-title-display">{{ $ticket->title }}</span>
                <form method="POST" action="{{route('tickets.destroy',['id' => $ticket->id])}}" data-api-delete-url="{{ route('api.tickets.destroy', ['id' => $ticket->id]) }}">
                    @csrf
                    @method('DELETE')
                    <input type="hidden" name="id" value="{{ $ticket->id }}">
                    <button type="submit">Supprimer le ticket</button>
                </form>
                <button type="button" id="open-edit-ticket-modal">Modifier le ticket</button>
            </h1>
            <dialog id="edit-ticket-modal">
                <form method="POST" action="{{ route('tickets.update', ['id' => $ticket->id]) }}" data-api-update-url="{{ route('api.tickets.update', ['id' => $ticket->id]) }}" id="edit-ticket-form">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="status" value="{{ $ticket->status }}">

                    <div>
                        <label for="edit-title">Titre du ticket</label>
                        <input type="text" id="edit-title" name="title" value="{{ $ticket->title }}" required>
                    </div>

                    <div>
                        <label for="edit-priority">Priorité</label>
                        <select id="edit-priority" name="priority">
                            <option value="low" {{ $ticket->priority == 'low' ? 'selected' : '' }}>Basse</option>
                            <option value="medium" {{ $ticket->priority == 'medium' ? 'selected' : '' }}>Moyenne</option>
                            <option value="high" {{ $ticket->priority == 'high' ? 'selected' : '' }}>Haute / Urgente</option>
                        </select>
                    </div>

                    <div>
                        <label for="edit-type">Type de facturation</label>
                        <select id="edit-type" name="facturable">
                            <option value="0" {{ ! $ticket->facturable ? 'selected' : '' }}>Inclus</option>
                            <option value="1" {{ $ticket->facturable ? 'selected' : '' }}>Facturable</option>
                        </select>
                    </div>

                    <div>
                        <label for="edit-description">Description détaillée</label>
                        <textarea id="edit-description" name="description" rows="5">{{ $ticket->description }}</textarea>
                    </div>

                    <div>
                        <button type="button" id="close-edit-ticket-modal">Annuler</button>
                        <button type="submit">Enregistrer les modifications</button>
                    </div>
                    <p id="edit-ticket-message" hidden></p>
                </form>
            </dialog>
            <div>
                <div>
                    <span>Statut : <span id="ticket-status-display">{{ $ticket->status }}</span></span>
                    <span>Priorité : <span id="ticket-priority-display">{{ $ticket->priority }}</span></span>
                </div>

                <div>
                    <div>
                        <h3>Description</h3>
                        <p id="ticket-description-display">{{ $ticket->description }}</p>
                    </div>

                    <div>
                        <p><strong>Type :</strong> <span id="ticket-facturable-display">{{ $ticket->facturable ? 'Facturable' : 'Inclus' }}</span></p>
                        <p><strong>Temps estimé :</strong></p>
                        <p><strong>Temps écoulé :</strong> -1 jours</p>
                    </div>

                    <div>
                        <h3>Collaborateurs</h3>
                    
                        
                    </div>
                </div>
            </div>
</div>
<script src="{{ asset('js/delete-ticket.js') }}" defer></script>
<script src="{{ asset('js/edit-ticket-modal.js') }}" defer></script>
