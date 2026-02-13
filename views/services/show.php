<?php $title = e($service['title']); ?>
<div class="row">
    <div class="col-lg-8">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= baseUrl('/services') ?>">Services</a></li>
                <li class="breadcrumb-item active"><?= e($service['title']) ?></li>
            </ol>
        </nav>
        
        <?php if (!empty($service['image'])): ?>
            <img src="<?= uploadsUrl(e($service['image'])) ?>" class="img-fluid rounded mb-3" alt="">
        <?php endif; ?>
        
        <h1><?= e($service['title']) ?></h1>
        <p class="text-muted">
            <span class="badge bg-primary"><?= e($service['category_name']) ?></span>
            <?php if (!empty($service['duration'])): ?>
                <span class="ms-2">• Durée : <?= $service['duration'] ?> min</span>
            <?php endif; ?>
        </p>
        <div class="mb-4">
            <h5>Description</h5>
            <p><?= nl2br(e($service['description'])) ?></p>
        </div>

        <h5>Avis (<?= count($reviews ?? []) ?>)</h5>
        <?php if (!empty($reviews)): ?>
            <div class="mb-3">
                <?php for ($i = 1; $i <= 5; $i++): ?>
                    <i class="bi bi-star<?= $i <= $avgRating ? '-fill' : '' ?> text-warning"></i>
                <?php endfor; ?>
                <span class="ms-2"><?= $avgRating ?> / 5</span>
            </div>
            <?php foreach ($reviews as $r): ?>
                <div class="border rounded p-3 mb-2">
                    <div class="d-flex justify-content-between">
                        <strong><?= e($r['client_name']) ?></strong>
                        <span>
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <i class="bi bi-star<?= $i <= $r['rating'] ? '-fill' : '' ?> text-warning small"></i>
                            <?php endfor; ?>
                        </span>
                    </div>
                    <?php if ($r['comment']): ?>
                        <p class="mb-0 mt-1"><?= e($r['comment']) ?></p>
                    <?php endif; ?>
                    <small class="text-muted"><?= date('d/m/Y', strtotime($r['created_at'])) ?></small>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="text-muted">Aucun avis pour le moment.</p>
        <?php endif; ?>
    </div>
    <div class="col-lg-4">
        <div class="card sticky-top">
            <div class="card-body">
                <h5 class="mb-3">Prestataire</h5>
                <p class="mb-4"><i class="bi bi-person-circle me-2"></i><?= e($service['provider_name']) ?></p>
                <?php if (isAuth() && $_SESSION['user_role'] === 'client'): ?>
                    <a href="<?= baseUrl('/booking/create/' . $service['id']) ?>" class="btn btn-primary w-100 btn-lg">Réserver maintenant</a>
                <?php elseif (!isAuth()): ?>
                    <a href="<?= baseUrl('/auth/login') ?>" class="btn btn-primary w-100 btn-lg">Connexion pour réserver</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
