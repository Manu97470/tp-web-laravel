@extends('layout.nav')
@section('titre', "Parametres")
@section('content')
<div class="ui-page">
    <header class="ui-page-header">
        <h1>Parametres du compte</h1>
    </header>

    <section class="ui-section">
        <h2>Informations de l utilisateur</h2>
        <p class="ui-info-line"><strong>Nom :</strong> {{ Auth::user()->name }}</p>
        <p class="ui-info-line"><strong>Email :</strong> {{ Auth::user()->email }}</p>
        <p class="ui-info-line"><strong>ID :</strong> {{ Auth::user()->id }}</p>
    </section>

    <section class="ui-section">
        <h2>Changer le mot de passe</h2>

        <form class="ui-form" method="POST" action="{{ route('settings.password.update') }}" id="settings-password-form" novalidate>
            @csrf
            @method('PUT')

            <div class="ui-form-group">
                <label for="current_password">Mot de passe actuel</label>
                <input
                    type="password"
                    id="current_password"
                    name="current_password"
                    autocomplete="current-password"
                    required
                >
                <p class="ui-form-message" data-error-for="current_password" hidden></p>
                @error('current_password', 'updatePassword')
                    <p class="ui-form-message">{{ $message }}</p>
                @enderror
            </div>

            <div class="ui-form-group">
                <label for="password">Nouveau mot de passe</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    autocomplete="new-password"
                    required
                >
                <p class="ui-form-message" data-error-for="password" hidden></p>
                @error('password', 'updatePassword')
                    <p class="ui-form-message">{{ $message }}</p>
                @enderror
            </div>

            <div class="ui-form-group">
                <label for="password_confirmation">Confirmation du nouveau mot de passe</label>
                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    autocomplete="new-password"
                    required
                >
                <p class="ui-form-message" data-error-for="password_confirmation" hidden></p>
                @error('password_confirmation', 'updatePassword')
                    <p class="ui-form-message">{{ $message }}</p>
                @enderror
            </div>

            <p class="ui-form-message" id="settings-password-form-message" hidden></p>

            @if (session('status') === 'password-updated')
                <p class="ui-success-message">Mot de passe mis a jour.</p>
            @endif

            <div class="ui-form-actions">
                <button class="ui-button" type="submit">Mettre a jour le mot de passe</button>
            </div>
        </form>
    </section>
</div>
<script src="{{ asset('js/settings-password-validation.js') }}" defer></script>
@endsection
