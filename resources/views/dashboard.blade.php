@extends('layout.nav')
@section('titre', "Tableau de bord")
@section('content')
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
                        @foreach ($tickets as $ticket)
                        <tr>
                            
                                <td>{{ $ticket->title }}</td>
                                <td>{{ $ticket->project->title }}</td>
                                <td>{{ $ticket->status }}</td>
                                
                            
                            <?php /*
                            {{--<?php foreach ($ticketslist as $ticket): ?>
                                <td><a href="ticket-detail.php?id=<?= $ticket['id'] ?>"><?= $ticket['titre'] ?></a></td>
                                <td><?= $ticket['type'] ?></td>
                                <td><span class="badge <?= $ticket['statut'] === 'Terminé' ? 'success' : ($ticket['statut'] === 'En cours' ? 'warning' : 'danger') ?>"><?= $ticket['statut'] ?></span></td>
                            <?php endforeach; ?>-->--}}*/?>

                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </section>
        </main>
@endsection
