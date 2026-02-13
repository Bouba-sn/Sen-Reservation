<?php $title = 'Mon espace prestataire'; ?>
<div class="row">
    <div class="col-lg-8">
        <h2 class="mb-4">Réservations récentes</h2>
        <?php if (empty($bookings)): ?>
            <div class="alert alert-info">Aucune réservation pour le moment.</div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Service</th>
                            <th>Client</th>
                            <th>Date</th>
                            <th>Heure</th>
                            <th>Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach (array_slice($bookings, 0, 10) as $b): ?>
                            <tr>
                                <td><?= e($b['service_title']) ?></td>
                                <td><?= e($b['client_name']) ?></td>
                                <td><?= date('d/m/Y', strtotime($b['date'])) ?></td>
                                <td><?= substr($b['time'], 0, 5) ?></td>
                                <td><span class="badge bg-<?= $b['status'] === 'en_attente' ? 'warning' : ($b['status'] === 'accepte' ? 'info' : 'secondary') ?>"><?= $b['status'] ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <a href="<?= baseUrl('/provider/bookings') ?>" class="btn btn-outline-primary">Voir toutes les réservations</a>
        <?php endif; ?>
    </div>
    <div class="col-lg-4">
        <h2 class="mb-4">Mes services</h2>
        <?php if (empty($services)): ?>
            <div class="alert alert-info">Aucun service. <a href="<?= baseUrl('/provider/create') ?>">Créer un service</a></div>
        <?php else: ?>
            <ul class="list-group">
                <?php foreach (array_slice($services, 0, 5) as $s): ?>
                    <li class="list-group-item d-flex justify-content-between">
                        <span><?= e($s['title']) ?></span>
                        <a href="<?= baseUrl('/provider/edit/' . $s['id']) ?>" class="btn btn-sm btn-outline-primary">Modifier</a>
                    </li>
                <?php endforeach; ?>
            </ul>
            <a href="<?= baseUrl('/provider/services') ?>" class="btn btn-outline-primary mt-2">Gérer mes services</a>
        <?php endif; ?>
    </div>
</div>
