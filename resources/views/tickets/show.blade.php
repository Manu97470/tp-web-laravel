@extends('layout.nav')
@section('titre', "Détails du Ticket")
@section('content')
<div class="ui-page">
    <div class="ui-page-header ui-page-header-inline">
        <h1 id="ticket-title-display">{{ $ticket->title }}</h1>
        <div class="ui-inline-actions">
            <form method="POST" action="{{ route('tickets.destroy', ['id' => $ticket->id]) }}" data-api-delete-url="{{ route('api.tickets.destroy', ['id' => $ticket->id]) }}" data-redirect-url="{{ route('tickets.index') }}">
                @csrf
                @method('DELETE')
                <input type="hidden" name="id" value="{{ $ticket->id }}">
                <button class="ui-button ui-button-danger" type="submit">Supprimer le ticket</button>
            </form>
            <button class="ui-button" type="button" id="open-edit-ticket-modal">Modifier le ticket</button>
        </div>
    </div>

    <dialog class="ui-dialog" id="edit-ticket-modal">
        <form class="ui-form ui-dialog-card" method="POST" action="{{ route('tickets.update', ['id' => $ticket->id]) }}" data-api-update-url="{{ route('api.tickets.update', ['id' => $ticket->id]) }}" id="edit-ticket-form">
            @csrf
            @method('PUT')
            <input type="hidden" name="status" value="{{ $ticket->status }}">

            <div class="ui-form-group">
                <label for="edit-title">Titre du ticket</label>
                <input type="text" id="edit-title" name="title" value="{{ $ticket->title }}" required>
            </div>

            <div class="ui-form-group">
                <label for="edit-priority">Priorité</label>
                <select id="edit-priority" name="priority">
                    <option value="low" {{ $ticket->priority == 'low' ? 'selected' : '' }}>Basse</option>
                    <option value="medium" {{ $ticket->priority == 'medium' ? 'selected' : '' }}>Moyenne</option>
                    <option value="high" {{ $ticket->priority == 'high' ? 'selected' : '' }}>Haute / Urgente</option>
                </select>
            </div>

            <div class="ui-form-group">
                <label for="edit-type">Type de facturation</label>
                <select id="edit-type" name="facturable">
                    <option value="0" {{ ! $ticket->facturable ? 'selected' : '' }}>Inclus</option>
                    <option value="1" {{ $ticket->facturable ? 'selected' : '' }}>Facturable</option>
                </select>
            </div>

            <div class="ui-form-group">
                <label for="edit-description">Description détaillée</label>
                <textarea id="edit-description" name="description" rows="5">{{ $ticket->description }}</textarea>
            </div>

            <div class="ui-form-actions">
                <button class="ui-button ui-button-secondary" type="button" id="close-edit-ticket-modal">Annuler</button>
                <button class="ui-button" type="submit">Enregistrer les modifications</button>
            </div>
            <p class="ui-form-message" id="edit-ticket-message" hidden></p>
        </form>
    </dialog>

    <div class="ui-section">
        <div class="ui-inline-actions">
            <span class="ui-badge">Statut : <span id="ticket-status-display">{{ $ticket->status }}</span></span>
            <span class="ui-badge ui-badge-secondary">Priorité : <span id="ticket-priority-display">{{ $ticket->priority }}</span></span>
        </div>

        <div class="ui-form-grid">
            <div class="ui-section ui-section-nested">
                <h3>Description</h3>
                <p id="ticket-description-display">{{ $ticket->description }}</p>
            </div>

            <div class="ui-section ui-section-nested">
                <p class="ui-info-line"><strong>Type :</strong> <span id="ticket-facturable-display">{{ $ticket->facturable ? 'Facturable' : 'Inclus' }}</span></p>
                <p class="ui-info-line"><strong>Temps estimé :</strong></p>
                <p class="ui-info-line"><strong>Temps écoulé :</strong> -1 jours</p>
            </div>

            <div class="ui-section ui-section-nested">
                <h3>Collaborateurs</h3>
                @if ($ticket->users->isNotEmpty())
                    <ul>
                        @foreach ($ticket->users as $user)
                            <li>{{ $user->name }} - {{ $user->email }}</li>
                        @endforeach
                    </ul>
                @else
                    <p class="ui-muted-text">Aucun collaborateur lie a ce ticket.</p>
                @endif
            </div>
        </div>
    </div>
</div>
<script src="{{ asset('js/delete-ticket.js') }}" defer></script>
<script src="{{ asset('js/edit-ticket-modal.js') }}" defer></script>
@endsection
