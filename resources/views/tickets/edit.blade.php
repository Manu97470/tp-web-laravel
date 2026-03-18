@extends('layout.nav')
@section('titre', "Modification de Ticket")
@section('content')

<div>
    <h1>Modifier le ticket</h1>
    <form method="POST" action="{{ route('tickets.update', ['id' => $ticket->id]) }}">
        @csrf
        @method('PUT')
        <input type="hidden" name="status" value="{{ $ticket->status }}">
        <div>
            <label for="title">Titre du ticket</label>
            <input type="text" id="title" name="title" value="{{ $ticket->title }}" required>
        </div>

        <div>
            <label for="priority">Priorité</label>
            <select id="priority" name="priority">
                <option value="low" {{ $ticket->priority == 'low' ? 'selected' : '' }}>Basse</option>
                <option value="medium" {{ $ticket->priority == 'medium' ? 'selected' : '' }}>Moyenne</option>
                <option value="high" {{ $ticket->priority == 'high' ? 'selected' : '' }}>Haute / Urgente</option>
            </select>
        </div>

        <div>
            <label for="type">Type de facturation</label>
            <select id="type" name="facturable">
                <option value="included" {{ $ticket->facturable == 'included' ? 'selected' : '' }}>Inclus (Gratuit)</option>
                <option value="facturable" {{ $ticket->facturable == 'facturable' ? 'selected' : '' }}>Facturable</option>
            </select>
        </div>

        <div>
            <label for="description">Description détaillée</label>
            <textarea id="description" name="description" rows="5">{{ $ticket->description }}</textarea>
        </div>

        <div>
            <a href="{{ route('tickets.index') }}">Annuler</a>
            <button type="submit">Enregistrer les modifications</button>
        </div>
    </form>
</div>