@extends('layouts.app')
@section('titre', "Création de Ticket")
@section('content')
<div class="ticket-form-main-ticket-content">
            <div class="ticket-form-header-with-actions">
                <h1>Créer un nouveau ticket</h1>
            </div>

            <div class="ticket-form-ticket-card">
                <form method="POST" class="ticket-form" id="form" action ="{{ route('tickets.store') }}">
                    @csrf
                    <input type="hidden" name="user_id" value="{{$user_id}}">
                    <div class="ticket-form-form-group">
                        <label for="title">Titre du ticket</label>
                        <input type="text" id="title" name="title" placeholder="Ex: Bug connexion BDD" required>
                    </div>

                    <div class="ticket-form-form-row">
                        <div class="ticket-form-form-group">
                            <label for="priority">Priorité</label>
                            <select id="priority" name="priority">
                                <option value="basse">Basse</option>
                                <option value="moyenne">Moyenne</option>
                                <option value="haute">Haute / Urgente</option>
                            </select>
                        </div>
                        <div class="ticket-form-form-group">
                            <label for="type">Type de facturation</label>
                            <select id="type" name="type">
                                <option value="inclus">Inclus (Gratuit)</option>
                                <option value="facturable">Facturable</option>
                            </select>
                        </div>
                    </div>

                    <div class="ticket-form-form-group">
                        <label for="description">Description détaillée</label>
                        <textarea id="description" name="description" rows="5"
                            placeholder="Décrivez le problème ou la demande..."></textarea>
                    </div>

                    <div class="ticket-form-form-row">
                        <div class="ticket-form-form-group">
                            <label for="estimate">Temps estimé</label>
                            <input type="text" id="estimate" name="estimate" placeholder="Ex: 1 semaine ou 10h">
                        </div>
                        <div class="ticket-form-form-group">
                            <div class="label-with-btn">
                                <label for="collabs">Collaborateurs assignés</label>
                                <button type="button" class="ticket-btn-add-collab" title="Ajouter un nouveau collaborateur" id="addcollaborator">
                                    <i class="fas fa-plus"></i> Ajouter
                                </button>
                            </div>
                            <select id="collabs" name="collabs" multiple>
                                <option value="1">Abraham Lincoln</option>
                                <option value="2">Georges Washington</option>
                                <option value="3">Thomas Jefferson</option>
                            </select>
                        </div>
                    </div>

                    <div class="ticket-form-form-actions">
                        <a href="tickets.php" class="ticket-btn-cancel">Annuler</a>
                        <button type="submit" class="ticket-btn-submit">Créer le ticket</button>
                    </div>
                </form>
            </div>
        </div>
@endsection