@extends('layout.nav')
@section('titre', "Modification de Ticket")
@section('content')

<div class="ui-page">
    <div class="ui-page-header">
        <h1>Modifier le ticket</h1>
    </div>
    <div class="ui-form-card">
    <form class="ui-form" method="POST" action="{{ route('tickets.update', ['id' => $ticket->id]) }}">
        @csrf
        @method('PUT')
        <input type="hidden" name="status" value="{{ $ticket->status }}">
        <div class="ui-form-group">
            <label for="title">Titre du ticket</label>
            <input type="text" id="title" name="title" value="{{ $ticket->title }}" required>
        </div>

        <div class="ui-form-group">
            <label for="priority">Priorité</label>
            <select id="priority" name="priority">
                <option value="low" {{ $ticket->priority == 'low' ? 'selected' : '' }}>Basse</option>
                <option value="medium" {{ $ticket->priority == 'medium' ? 'selected' : '' }}>Moyenne</option>
                <option value="high" {{ $ticket->priority == 'high' ? 'selected' : '' }}>Haute / Urgente</option>
            </select>
        </div>

        <div class="ui-form-group">
            <label for="type">Type de facturation</label>
            <select id="type" name="facturable">
                <option value="0" {{ ! $ticket->facturable ? 'selected' : '' }}>Non</option>
                <option value="1" {{ $ticket->facturable ? 'selected' : '' }}>Oui</option>
            </select>
        </div>

        <div class="ui-form-group">
            <label for="description">Description détaillée</label>
            <textarea id="description" name="description" rows="5">{{ $ticket->description }}</textarea>
        </div>

        <div class="ui-form-actions">
            <a class="ui-button ui-button-secondary" href="{{ route('tickets.index') }}">Annuler</a>
            <button class="ui-button" type="submit">Enregistrer les modifications</button>
        </div>
    </form>
    </div>
</div>
