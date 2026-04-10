@extends('layout.nav')
@section('titre', "Parametres")
@section('content')
<div>
    <header>
        <h1>Parametres du compte</h1>
    </header>

    <section>
        <h2>Informations de l utilisateur</h2>
        <p><strong>Nom :</strong> {{ Auth::user()->name }}</p>
        <p><strong>Email :</strong> {{ Auth::user()->email }}</p>
        <p><strong>ID :</strong> {{ Auth::user()->id }}</p>
    </section>

    <section>
        <h2>Changer le mot de passe</h2>

        <form method="POST" action="{{ route('settings.password.update') }}" id="settings-password-form" novalidate>
            @csrf
            @method('PUT')

            <div>
                <label for="current_password">Mot de passe actuel</label>
                <input
                    type="password"
                    id="current_password"
                    name="current_password"
                    autocomplete="current-password"
                    required
                >
                <p data-error-for="current_password" hidden></p>
                @error('current_password', 'updatePassword')
                    <p>{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password">Nouveau mot de passe</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    autocomplete="new-password"
                    required
                >
                <p data-error-for="password" hidden></p>
                @error('password', 'updatePassword')
                    <p>{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password_confirmation">Confirmation du nouveau mot de passe</label>
                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    autocomplete="new-password"
                    required
                >
                <p data-error-for="password_confirmation" hidden></p>
                @error('password_confirmation', 'updatePassword')
                    <p>{{ $message }}</p>
                @enderror
            </div>

            <p id="settings-password-form-message" hidden></p>

            @if (session('status') === 'password-updated')
                <p>Mot de passe mis a jour.</p>
            @endif

            <button type="submit">Mettre a jour le mot de passe</button>
        </form>
    </section>
</div>
<script src="{{ asset('js/settings-password-validation.js') }}" defer></script>
@endsection
