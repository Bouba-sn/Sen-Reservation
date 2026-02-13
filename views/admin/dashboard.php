<?php $title = 'Admin'; ?>
<h2 class="mb-4">Tableau de bord</h2>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <h5 class="card-title">Utilisateurs</h5>
                <p class="display-6 mb-0"><?= $stats['users'] ?? 0 ?></p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <h5 class="card-title">Services</h5>
                <p class="display-6 mb-0"><?= $stats['services'] ?? 0 ?></p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-info text-white">
            <div class="card-body">
                <h5 class="card-title">Réservations</h5>
                <p class="display-6 mb-0"><?= $stats['bookings'] ?? 0 ?></p>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-6 mb-4">
        <h5 class="mb-3">Statut des réservations</h5>
        <ul class="list-group">
            <?php 
            $statusLabels = [
                'en_attente' => 'En attente',
                'accepte' => 'Acceptées',
                'refuse' => 'Refusées',
                'termine' => 'Terminées',
                'annule' => 'Annulées',
            ];
            foreach ($stats['bookings_by_status'] ?? [] as $status => $count): ?>
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <span><?= $statusLabels[$status] ?? ucfirst($status) ?></span>
                    <span class="badge bg-primary"><?= $count ?></span>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
    <div class="col-lg-6">
        <h5>Réservations récentes</h5>
        <div class="table-responsive">
            <table class="table table-sm">
                <thead>
                    <tr>
                        <th>Service</th>
                        <th>Client</th>
                        <th>Statut</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recentBookings ?? [] as $b): ?>
                        <tr>
                            <td><?= e($b['service_title']) ?></td>
                            <td><?= e($b['client_name']) ?></td>
                            <td>
                                <?php
                                $statusBadges = [
                                    'en_attente' => 'warning',
                                    'accepte' => 'info',
                                    'refuse' => 'danger',
                                    'termine' => 'success',
                                    'annule' => 'secondary',
                                ];
                                $statusLabels = [
                                    'en_attente' => 'En attente',
                                    'accepte' => 'Acceptée',
                                    'refuse' => 'Refusée',
                                    'termine' => 'Terminée',
                                    'annule' => 'Annulée',
                                ];
                                ?>
                                <span class="badge bg-<?= $statusBadges[$b['status']] ?? 'secondary' ?>"><?= $statusLabels[$b['status']] ?? $b['status'] ?></span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="mt-4 d-flex gap-2 flex-wrap">
    <a href="<?= baseUrl('/admin/users') ?>" class="btn btn-outline-primary">Gérer les utilisateurs</a>
    <a href="<?= baseUrl('/admin/categories') ?>" class="btn btn-outline-primary">Gérer les catégories</a>
    <a href="<?= baseUrl('/admin/services') ?>" class="btn btn-outline-primary">Gérer les services</a>
</div>
