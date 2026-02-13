<?php $title = 'Modifier la catégorie'; ?>
<h2 class="mb-4">Modifier : <?= e($category['name']) ?></h2>

<form method="POST" action="<?= baseUrl('/admin/edit-category/' . $category['id']) ?>">
    <input type="hidden" name="csrf_token" value="<?= $csrf_token ?? '' ?>">
    <div class="mb-3">
        <label class="form-label">Nom</label>
        <input type="text" name="name" class="form-control" value="<?= e($category['name']) ?>" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Description</label>
        <textarea name="description" class="form-control" rows="3"><?= e($category['description'] ?? '') ?></textarea>
    </div>
    <button type="submit" class="btn btn-primary">Enregistrer</button>
    <a href="<?= baseUrl('/admin/categories') ?>" class="btn btn-outline-secondary">Annuler</a>
</form>
