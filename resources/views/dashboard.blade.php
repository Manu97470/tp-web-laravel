<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>
    <div class="app-container">
        <nav class="sidebar">
            <h2>TicketingApp</h2>
            <ul>
                <li><a href="dashboard.php" class="active">Tableau de bord</a></li>
                <li><a href="projects.php">Mes Projets</a></li>
                <li><a href="tickets.php">Tickets</a></li>
                <li><a href="settings.php" class="settings-link">Paramètres</a></li>
            </ul>

            <div class="user-info">
                <a href="profile.php" style="text-decoration: none; color: inherit;">{{$username}}</a>
                <a href="connectionPage.php"><button class="logout-btn">Déconnexion</button></a>
            </div>
        </nav>

        <main class="dashboard-content">
            <header>
                <h1>Tableau de Bord</h1>
            </header>

            <section class="dashboard-stats-grid">
                <div class="dashboard-card">
                    <h3>{{$totalTickets}}</h3>
                    <p>Tickets en cours</p>
                </div>
                <div class="dashboard-card">
                    <h3>{{$totalTickets}}</h3>
                    <p>À valider</p>
                </div>
                <div class="dashboard-card">
                    <h3></h3>
                    <p>Temps cette semaine</p>
                </div>
            </section>

            <section class="dashboard-recent-activity">
                <h2>Activités récentes</h2>
                <table>
                    <thead>
                        <tr>
                            <th>Ticket</th>
                            <th>Projet</th>
                            <th>Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <?php /*
                            {{--<?php foreach ($ticketslist as $ticket): ?>
                                <td><a href="ticket-detail.php?id=<?= $ticket['id'] ?>"><?= $ticket['titre'] ?></a></td>
                                <td><?= $ticket['type'] ?></td>
                                <td><span class="badge <?= $ticket['statut'] === 'Terminé' ? 'success' : ($ticket['statut'] === 'En cours' ? 'warning' : 'danger') ?>"><?= $ticket['statut'] ?></span></td>
                            <?php endforeach; ?>-->--}}*/?>
                        </tr>
                    </tbody>
                </table>
            </section>
        </main>
    </div>
</body>

</html>