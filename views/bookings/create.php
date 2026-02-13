<?php $title = 'Réserver'; ?>
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="<?= baseUrl('/services') ?>">Services</a></li>
        <li class="breadcrumb-item"><a href="<?= baseUrl('/service/' . $service['id']) ?>"><?= e($service['title']) ?></a></li>
        <li class="breadcrumb-item active">Réservation</li>
    </ol>
</nav>

<h2 class="mb-4">Réserver : <?= e($service['title']) ?></h2>

<div class="row">
    <div class="col-lg-6">
        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <ul class="mb-0">
                    <?php foreach ($errors as $err): ?>
                        <li><?= e($err) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="POST" action="<?= baseUrl('/booking/create/' . $service['id']) ?>">
            <input type="hidden" name="csrf_token" value="<?= $csrf_token ?? '' ?>">
            <div class="mb-3">
                <label class="form-label">Date souhaitée</label>
                <input type="date" name="date" class="form-control" value="<?= e($old['date'] ?? '') ?>" min="<?= date('Y-m-d') ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Heure souhaitée</label>
                <input type="time" name="time" class="form-control" value="<?= e($old['time'] ?? '09:00') ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Notes (optionnel)</label>
                <textarea name="notes" class="form-control" rows="3"><?= e($old['notes'] ?? '') ?></textarea>
            </div>
            <button type="submit" class="btn btn-primary btn-lg">Envoyer la demande</button>
            <a href="<?= baseUrl('/service/' . $service['id']) ?>" class="btn btn-outline-secondary">Annuler</a>
        </form>
    </div>
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h5 class="mb-3"><?= e($service['title']) ?></h5>
                <p class="text-muted mb-2"><i class="bi bi-person me-2"></i><?= e($service['provider_name']) ?></p>
                <?php if (!empty($service['description'])): ?>
                    <p class="text-muted"><?= e($service['description']) ?></p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
