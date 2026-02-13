<?php $title = isset($service['id']) ? 'Modifier le service' : 'Nouveau service'; ?>
<h2 class="mb-4"><?= $title ?></h2>

<?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
        <ul class="mb-0">
            <?php foreach ($errors as $err): ?>
                <li><?= e($err) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form method="POST" action="<?= isset($service['id']) ? baseUrl('/provider/edit/' . $service['id']) : baseUrl('/provider/create') ?>" enctype="multipart/form-data">
    <input type="hidden" name="csrf_token" value="<?= $csrf_token ?? '' ?>">
    <div class="mb-3">
        <label class="form-label">Titre</label>
        <input type="text" name="title" class="form-control" value="<?= e($service['title'] ?? $old['title'] ?? '') ?>" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Catégorie</label>
        <select name="category_id" class="form-select" required>
            <option value="">Sélectionner...</option>
            <?php foreach ($categories ?? [] as $cat): ?>
                <option value="<?= $cat['id'] ?>" <?= ($service['category_id'] ?? $old['category_id'] ?? '') == $cat['id'] ? 'selected' : '' ?>><?= e($cat['name']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">Description</label>
        <textarea name="description" class="form-control" rows="4" required><?= e($service['description'] ?? $old['description'] ?? '') ?></textarea>
    </div>
    <div class="row">
        <div class="col-md-4 mb-3">
            <label class="form-label">Prix (FCFA)</label>
            <input type="number" name="price" class="form-control" value="<?= e($service['price'] ?? $old['price'] ?? '') ?>" min="0" step="100" required>
        </div>
        <div class="col-md-4 mb-3">
            <label class="form-label">Durée (minutes)</label>
            <input type="number" name="duration" class="form-control" value="<?= e($service['duration'] ?? $old['duration'] ?? 60) ?>" min="15">
        </div>
        <div class="col-md-4 mb-3">
            <label class="form-label">Image</label>
            <input type="file" name="image" class="form-control" accept="image/*">
            <?php if (!empty($service['image'])): ?>
                <small class="text-muted">Image actuelle : <?= e($service['image']) ?></small>
            <?php endif; ?>
        </div>
    </div>
    <button type="submit" class="btn btn-primary"><?= isset($service['id']) ? 'Enregistrer' : 'Créer' ?></button>
    <a href="<?= baseUrl('/provider/services') ?>" class="btn btn-outline-secondary">Annuler</a>
</form>
