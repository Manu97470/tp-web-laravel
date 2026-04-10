@extends('layout.nav')
@section('titre', "Création de Ticket")
@section('content')
<div class="ui-page">
            <div class="ui-page-header">
                <h1>Créer un nouveau ticket</h1>
            </div>

            <div class="ui-form-card">
                <form class="ui-form" method="POST" id="form" action ="{{ route('tickets.store') }}">
                    @csrf
                    <input type="hidden" name="status" value="open">
                    <input type="hidden" name="user_id" value="{{--  --}}">
                    <div class="ui-form-group">
                        <label for="title">Titre du ticket</label>
                        <input type="text" id="title" name="title" placeholder="Ex: Bug connexion BDD" required>
                    </div>

                    <div class="ui-form-grid">
                        <div class="ui-form-group">
                            <label for="priority">Priorité</label>
                            <select id="priority" name="priority">
                                <option value="low">Basse</option>
                                <option value="medium">Moyenne</option>
                                <option value="high">Haute / Urgente</option>
                            </select>
                        </div>
                        <div class="ui-form-group">
                            <label for="type">Type de facturation</label>
                            <select id="type" name="facturable">{{-- le nom change pour la bbd sinon je oids tout changer et j'i aps envie --}}
                                <option value="0">Non</option>
                                <option value="1">Oui</option>
                            </select>
                        </div>
                    </div>

                    <div class="ui-form-group">
                        <label for="description">Description détaillée</label>
                        <textarea id="description" name="description" rows="5"
                            placeholder="Décrivez le problème ou la demande..."></textarea>
                    </div>

                    <div class="ui-form-grid">
                        <div class="ui-form-group">
                            <label for="estimate">Temps estimé</label>
                            <input type="text" id="estimate" name="estimate" placeholder="Ex: 1 semaine ou 10h">
                        </div>
                        <div class="ui-form-group">
                            <div class="ui-inline-actions">
                                <label for="collabs">Collaborateurs assignés</label>
                                <button class="ui-button ui-button-secondary" type="button" title="Ajouter un nouveau collaborateur" id="addcollaborator">
                                    <i></i> Ajouter
                                </button>
                            </div>
                            <select id="collabs" name="collabs" multiple>
                                <option value="1">Abraham Lincoln</option>
                                <option value="2">Georges Washington</option>
                                <option value="3">Thomas Jefferson</option>
                            </select>
                        </div>
                    </div>

                    <div class="ui-form-actions">
                        <a class="ui-button ui-button-secondary" href="{{ route('tickets.index') }}">Annuler</a>
                        <button class="ui-button" type="submit">Créer le ticket</button>
                    </div>
                </form>
            </div>
        </div>
@endsection
