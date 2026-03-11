<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <title>Connexion</title>
</head>

<body>
    <div class="connexion-page">
        <div class="connexion-titre">
            <h1>Ticket Manager</h1>
        </div>
        <div class="connexion-container">
            <h1>Connexion</h1>
            <form action="{{ route('login.submit') }}" id="connexion-connection-form" method="POST">
                 @csrf
                <div class="connexion-form-group">
                    <label for="userid">Identifiant:</label>
                    <input type="text" id="userid" name="userid">
                    <span id="userid-error" class="connection-error-message titanic">Identifiant requis</span>
                    <span id="userid-invalid-error" class="connection-error-message titanic">Identifiant inconnu</span>
                </div>
                <div class="connexion-form-group">
                    <label for="password">Mot de passe : </label>
                    <input type="password" id="password" name="password">
                    <span id="password-error" class="connection-error-message titanic">Mot de passe trop court (minimum 4 caractères)</span>
                    <span id="password-required-error" class="connection-error-message titanic">Mot de passe requis</span>
                </div>
                <input type="submit" value="Se connecter" id="connectButton">
            </form>
            <a href="inscription-page.php" class="connexion-link">Pas de compte ? Inscrivez-vous</a>
            <a href="reset-password.php" class="connexion-link">Mot de passe oublié ? Réinitialisez-le</a>
        </div>
    </div>
    <script src="{{ asset('js/connexionScript.js') }}"></script>
</body>

</html>