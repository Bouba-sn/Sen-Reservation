<?php $title = 'Accueil'; ?>
<div class="hero-section bg-primary text-white rounded-3 p-5 mb-5 text-center">
    <h1 class="display-4 fw-bold">Réservez des services locaux facilement</h1>
    <p class="lead mb-4">Trouvez des prestataires qualifiés près de chez vous : coiffure, bien-être, ménage, cours et plus encore.</p>
    <a href="<?= baseUrl('/services') ?>" class="btn btn-light btn-lg">
        <i class="bi bi-search me-2"></i>Explorer les services
    </a>
</div>

<h2 class="h4 mb-3">Catégories populaires</h2>
<div class="row g-3 mb-5">
    <?php foreach (array_slice($categories ?? [], 0, 6) as $cat): ?>
        <div class="col-6 col-md-4 col-lg-2">
            <a href="<?= baseUrl('/services?category=' . $cat['id']) ?>" class="text-decoration-none">
                <div class="card h-100 text-center hover-shadow">
                    <div class="card-body">
                        <i class="bi bi-tag display-6 text-primary"></i>
                        <p class="card-text mb-0 mt-2"><?= e($cat['name']) ?></p>
                    </div>
                </div>
            </a>
        </div>
    <?php endforeach; ?>
</div>

<h2 class="h4 mb-3">Services récents</h2>
<div class="row g-4">
    <?php foreach ($services ?? [] as $service): ?>
        <div class="col-md-6 col-lg-3">
            <div class="card h-100">
                <?php if (!empty($service['image'])): ?>
                    <img src="<?= uploadsUrl(e($service['image'])) ?>" class="card-img-top" alt="" height="160" style="object-fit: cover;">
                <?php else: ?>
                    <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 160px;">
                        <i class="bi bi-image display-4 text-muted"></i>
                    </div>
                <?php endif; ?>
                <div class="card-body">
                    <span class="badge bg-secondary mb-2"><?= e($service['category_name'] ?? '') ?></span>
                    <h5 class="card-title"><?= e($service['title']) ?></h5>
                    <p class="card-text text-muted small"><?= e(mb_substr($service['description'], 0, 80)) ?>...</p>
                    <a href="<?= baseUrl('/service/' . $service['id']) ?>" class="btn btn-primary btn-sm mt-2">Voir le service</a>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>
<?php if (empty($services)): ?>
    <p class="text-muted">Aucun service disponible pour le moment.</p>
<?php endif; ?>
