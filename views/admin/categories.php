<?php $title = 'Catégories'; ?>
<h2 class="mb-4">Gestion des catégories</h2>

<div class="row">
    <div class="col-lg-5 mb-4">
        <div class="card">
            <div class="card-body">
                <h5>Ajouter une catégorie</h5>
                <form method="POST" action="<?= baseUrl('/admin/categories') ?>">
                    <input type="hidden" name="csrf_token" value="<?= $csrf_token ?? '' ?>">
                    <div class="mb-3">
                        <label class="form-label">Nom</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="2"></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Ajouter</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-7">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Nom</th>
                    <th>Slug</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($categories ?? [] as $c): ?>
                    <tr>
                        <td><?= e($c['name']) ?></td>
                        <td><code><?= e($c['slug']) ?></code></td>
                        <td>
                            <a href="<?= baseUrl('/admin/edit-category/' . $c['id']) ?>" class="btn btn-sm btn-outline-primary">Modifier</a>
                            <form method="POST" action="<?= baseUrl('/admin/delete-category/' . $c['id']) ?>" class="d-inline" onsubmit="return confirm('Supprimer ?');">
                                <input type="hidden" name="csrf_token" value="<?= $csrf_token ?? '' ?>">
                                <button type="submit" class="btn btn-sm btn-outline-danger">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
