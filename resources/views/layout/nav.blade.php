<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('titre')</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>
    <div class="app-container">
        <nav class="sidebar">
            <h2>TicketingApp</h2>
            <ul>
                <li><a href="{{ route('dashboard.index') }}" class="active">Tableau de bord</a></li>
                <li><a href="{{ route('projects.index') }}">Mes Projets</a></li>
                <li><a href="{{ route('tickets.index') }}">Tickets</a></li>
                <li><a href="{{ route('settings.index') }}" class="settings-link">Paramètres</a></li>
            </ul>

            <div class="user-info">
                <a href="profile.php" style="text-decoration: none; color: inherit;">{{Auth::user()->name}}</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="logout-btn" type="submit">Déconnexion</button>
                </form>
            </div>
        </nav>

        
            
@yield('content')
           
    </div>
</body>

</html>
