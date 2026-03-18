@extends('layout.nav')
@section('titre', "Projects")
@section('content')
<div class="app-container">
        <nav class="sidebar">
            <h2>TicketingApp</h2>
            <ul>
                <li><a href="dashboard.php">Tableau de bord</a></li>
                <li><a href="projects.php" class="active">Mes Projets</a></li>
                <li><a href="tickets.php">Tickets</a></li>
                <li><a href="settings.php" class="settings-link">Paramètres</a></li>
            </ul>
            <div class="user-info">
                <a href="profile.php" style="text-decoration: none; color: inherit;">Emmanuel (Admin)</a>
                <a href="connectionPage.php"><button class="logout-btn">Déconnexion</button></a>
            </div>
        </nav>

        <div class="project-main-ticket-content">
            <div class="project-header-with-actions">
                <h1>Liste des Projets</h1>
                <button class="project-btn-primary-action" id="newProject">+ Nouveau Projet</button>
            </div>

            <div class="project-project-card-container">
                <table class="project-project-table">
                    <thead>
                        <tr>
                            <th>Nom du Projet</th>
                            <th>Client</th>
                            <th>Budget</th>
                            <th>Tickets actifs</th>
                            <th>Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><a href="project-detail.php"><strong>Projet 1</strong></a></td>
                            <td>Bernard</td>
                            <td>4 500 €</td>
                            <td><span class="project-count-badge">5</span></td>
                            <td><span class="project-status-pill progress">En cours</span></td>
                        </tr>
                        <tr>
                            <td><strong>Projet 2</strong></td>
                            <td>Jean</td>
                            <td>12 000 €</td>
                            <td><span class="project-count-badge">12</span></td>
                            <td><span class="project-status-pill pending">En attente</span></td>
                        </tr>
                        <tr>
                            <td><strong>Projet 3</strong></td>
                            <td>Bernard 2</td>
                            <td>800 € / mois</td>
                            <td><span class="project-count-badge">2</span></td>
                            <td><span class="project-status-pill completed">Terminé</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection