<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>@yield('titre')</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>
    <div class="app-container">
        <nav class="sidebar">
            <h2>TicketingApp</h2>
            <ul>
                <li><a href="{{ route('dashboard') }}" class="active">Tableau de bord</a></li>
                <li><a href="{{-- route('projects') --}}">Mes Projets</a></li>
                <li><a href="{{ route('tickets.index') }}">Tickets</a></li>
                <li><a href="{{-- route('settings') --}}" class="settings-link">Paramètres</a></li>
            </ul>

            <div class="user-info">
                <a href="profile.php" style="text-decoration: none; color: inherit;">{{session('username')}}</a>
                <a href="connectionPage.php"><button class="logout-btn">Déconnexion</button></a>
            </div>
        </nav>

        
            
@yield('content')
           
    </div>
</body>

</html>