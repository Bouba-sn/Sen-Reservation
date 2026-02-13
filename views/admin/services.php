<?php $title = 'Services'; ?>
<h2 class="mb-4">Gestion des services</h2>

<div class="table-responsive">
    <table class="table table-hover">
        <thead>
            <tr>
                <th>ID</th>
                <th>Titre</th>
                <th>Catégorie</th>
                <th>Prestataire</th>
                <th>Prix</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($services ?? [] as $s): ?>
                <tr>
                    <td><?= $s['id'] ?></td>
                    <td><?= e($s['title']) ?></td>
                    <td><?= e($s['category_name'] ?? '') ?></td>
                    <td><?= e($s['provider_name'] ?? '') ?></td>
                    <td><?= number_format($s['price'], 0, ',', ' ') ?> FCFA</td>
                    <td>
                        <a href="<?= baseUrl('/service/' . $s['id']) ?>" class="btn btn-sm btn-outline-primary" target="_blank">Voir</a>
                        <form method="POST" action="<?= baseUrl('/admin/delete-service/' . $s['id']) ?>" class="d-inline" onsubmit="return confirm('Supprimer ce service ?');">
                            <input type="hidden" name="csrf_token" value="<?= $csrf_token ?? '' ?>">
                            <button type="submit" class="btn btn-sm btn-danger">Supprimer</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
