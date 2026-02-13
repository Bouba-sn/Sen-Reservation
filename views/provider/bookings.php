<?php $title = 'Réservations'; ?>
<h2 class="mb-4">Mes réservations</h2>

<?php if (empty($bookings)): ?>
    <div class="alert alert-info">Aucune réservation.</div>
<?php else: ?>
    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Service</th>
                    <th>Client</th>
                    <th>Contact</th>
                    <th>Date</th>
                    <th>Heure</th>
                    <th>Prix</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($bookings as $b): ?>
                    <tr>
                        <td><?= e($b['service_title']) ?></td>
                        <td><?= e($b['client_name']) ?></td>
                        <td><?= e($b['client_email']) ?><br><small><?= e($b['client_phone'] ?? '-') ?></small></td>
                        <td><?= date('d/m/Y', strtotime($b['date'])) ?></td>
                        <td><?= substr($b['time'], 0, 5) ?></td>
                        <td><?= number_format($b['price'], 0, ',', ' ') ?> FCFA</td>
                        <td>
                            <?php
                            $badges = ['en_attente' => 'warning', 'accepte' => 'info', 'refuse' => 'danger', 'termine' => 'success', 'annule' => 'secondary'];
                            $labels = ['en_attente' => 'En attente', 'accepte' => 'Acceptée', 'refuse' => 'Refusée', 'termine' => 'Terminée', 'annule' => 'Annulée'];
                            ?>
                            <span class="badge bg-<?= $badges[$b['status']] ?? 'secondary' ?>"><?= $labels[$b['status']] ?? $b['status'] ?></span>
                        </td>
                        <td>
                            <?php if ($b['status'] === 'en_attente'): ?>
                                <form method="POST" action="<?= baseUrl('/provider/accept-booking/' . $b['id']) ?>" class="d-inline">
                                    <input type="hidden" name="csrf_token" value="<?= $csrf_token ?? '' ?>">
                                    <button type="submit" class="btn btn-sm btn-success">Accepter</button>
                                </form>
                                <form method="POST" action="<?= baseUrl('/provider/refuse-booking/' . $b['id']) ?>" class="d-inline">
                                    <input type="hidden" name="csrf_token" value="<?= $csrf_token ?? '' ?>">
                                    <button type="submit" class="btn btn-sm btn-danger">Refuser</button>
                                </form>
                            <?php elseif ($b['status'] === 'accepte'): ?>
                                <form method="POST" action="<?= baseUrl('/provider/complete-booking/' . $b['id']) ?>" class="d-inline">
                                    <input type="hidden" name="csrf_token" value="<?= $csrf_token ?? '' ?>">
                                    <button type="submit" class="btn btn-sm btn-primary">Marquer terminé</button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
