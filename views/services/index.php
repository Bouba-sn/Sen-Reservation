<?php $title = 'Services'; ?>
<h2 class="mb-4">Tous les services</h2>

<form method="GET" class="row g-3 mb-4 p-4 bg-white rounded shadow-sm">
    <div class="col-md-8">
        <label class="form-label">Recherche</label>
        <input type="text" name="q" class="form-control" id="searchInput" placeholder="Rechercher un service..." value="<?= e($filters['search'] ?? '') ?>">
    </div>
    <div class="col-md-3">
        <label class="form-label">Catégorie</label>
        <select name="category" class="form-select">
            <option value="">Toutes les catégories</option>
            <?php foreach ($categories ?? [] as $cat): ?>
                <option value="<?= $cat['id'] ?>" <?= ($filters['category_id'] ?? '') == $cat['id'] ? 'selected' : '' ?>><?= e($cat['name']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-md-1 d-flex align-items-end">
        <button type="submit" class="btn btn-primary w-100">Filtrer</button>
    </div>
</form>

<div id="searchResults"></div>

<div class="row g-4" id="servicesList">
    <?php foreach ($services ?? [] as $service): ?>
        <div class="col-md-6 col-lg-4">
            <div class="card h-100">
                <?php if (!empty($service['image'])): ?>
                    <img src="<?= uploadsUrl(e($service['image'])) ?>" class="card-img-top" alt="" height="180" style="object-fit: cover;">
                <?php else: ?>
                    <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 180px;">
                        <i class="bi bi-image display-4 text-muted"></i>
                    </div>
                <?php endif; ?>
                <div class="card-body">
                    <span class="badge bg-secondary mb-2"><?= e($service['category_name'] ?? '') ?></span>
                    <h5 class="card-title"><?= e($service['title']) ?></h5>
                    <p class="card-text text-muted small"><?= e(mb_substr($service['description'], 0, 100)) ?>...</p>
                    <a href="<?= baseUrl('/service/' . $service['id']) ?>" class="btn btn-primary btn-sm mt-2">Voir le service</a>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<?php if (empty($services)): ?>
    <p class="text-muted text-center py-5">Aucun service trouvé.</p>
<?php endif; ?>

<?php if ($totalPages > 1): ?>
    <nav class="mt-4">
        <ul class="pagination justify-content-center">
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <li class="page-item <?= $i === $page ? 'active' : '' ?>">
                    <a class="page-link" href="<?= baseUrl('/services?' . http_build_query(array_merge($_GET, ['page' => $i]))) ?>"><?= $i ?></a>
                </li>
            <?php endfor; ?>
        </ul>
    </nav>
<?php endif; ?>
