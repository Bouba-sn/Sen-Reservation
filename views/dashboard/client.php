<?php $title = 'Mon espace'; ?>
<h2 class="mb-4">Mes réservations</h2>
<?php if (empty($bookings)): ?>
    <div class="alert alert-info d-flex align-items-center justify-content-between">
        <span>Vous n'avez aucune réservation pour le moment.</span>
        <a href="<?= baseUrl('/services') ?>" class="btn btn-primary btn-sm">Explorer les services</a>
    </div>
<?php else: ?>
    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                        <th>Service</th>
                    <th>Date</th>
                    <th>Heure</th>
                    <th>Statut</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($bookings as $b): ?>
                    <tr>
                        <td><?= e($b['service_title']) ?></td>
                        <td><?= date('d/m/Y', strtotime($b['date'])) ?></td>
                        <td><?= substr($b['time'], 0, 5) ?></td>
                        <td>
                            <?php
                            $badges = [
                                'en_attente' => 'warning',
                                'accepte' => 'info',
                                'refuse' => 'danger',
                                'termine' => 'success',
                                'annule' => 'secondary',
                            ];
                            $labels = [
                                'en_attente' => 'En attente',
                                'accepte' => 'Acceptée',
                                'refuse' => 'Refusée',
                                'termine' => 'Terminée',
                                'annule' => 'Annulée',
                            ];
                            ?>
                            <span class="badge bg-<?= $badges[$b['status']] ?? 'secondary' ?>"><?= $labels[$b['status']] ?? $b['status'] ?></span>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
