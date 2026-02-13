<?php $title = 'Mes services'; ?>
<h2 class="mb-4">Mes services</h2>
<a href="<?= baseUrl('/provider/create') ?>" class="btn btn-primary mb-4"><i class="bi bi-plus-lg me-2"></i>Nouveau service</a>

<?php if (empty($services)): ?>
    <div class="alert alert-info">Aucun service. Créez votre premier service !</div>
<?php else: ?>
    <div class="row g-4">
        <?php foreach ($services as $s): ?>
            <div class="col-md-6 col-lg-4">
                <div class="card h-100">
                    <?php if (!empty($s['image'])): ?>
                        <img src="<?= uploadsUrl(e($s['image'])) ?>" class="card-img-top" alt="" height="150" style="object-fit: cover;">
                    <?php else: ?>
                        <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 150px;">
                            <i class="bi bi-image display-4 text-muted"></i>
                        </div>
                    <?php endif; ?>
                    <div class="card-body">
                        <span class="badge bg-secondary"><?= e($s['category_name']) ?></span>
                        <h5 class="card-title mt-2"><?= e($s['title']) ?></h5>
                        <p class="text-primary fw-bold"><?= number_format($s['price'], 0, ',', ' ') ?> FCFA</p>
                        <div class="d-flex gap-2">
                            <a href="<?= baseUrl('/provider/edit/' . $s['id']) ?>" class="btn btn-sm btn-outline-primary">Modifier</a>
                            <form method="POST" action="<?= baseUrl('/provider/delete/' . $s['id']) ?>" class="d-inline" onsubmit="return confirm('Supprimer ce service ?');">
                                <input type="hidden" name="csrf_token" value="<?= $csrf_token ?? '' ?>">
                                <button type="submit" class="btn btn-sm btn-outline-danger">Supprimer</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
