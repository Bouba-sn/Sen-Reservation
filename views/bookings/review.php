<?php $title = 'Laisser un avis'; ?>
<h2 class="mb-4">Noter la réservation : <?= e($booking['service_title']) ?></h2>

<form method="POST" action="<?= baseUrl('/booking/review/' . $booking['id']) ?>">
    <input type="hidden" name="csrf_token" value="<?= $csrf_token ?? '' ?>">
    <div class="mb-4">
        <label class="form-label">Note</label>
        <div class="d-flex gap-2" id="ratingStars">
            <?php $selected = (int)($old['rating'] ?? 5); ?>
            <?php for ($i = 1; $i <= 5; $i++): ?>
                <label class="cursor-pointer mb-0">
                    <input type="radio" name="rating" value="<?= $i ?>" class="d-none" <?= $selected == $i ? 'checked' : '' ?>>
                    <i class="bi bi-star<?= $i <= $selected ? '-fill' : '' ?> display-4 text-warning rating-star" data-value="<?= $i ?>"></i>
                </label>
            <?php endfor; ?>
        </div>
    </div>
    <div class="mb-3">
        <label class="form-label">Commentaire (optionnel)</label>
        <textarea name="comment" class="form-control" rows="4"><?= e($old['comment'] ?? '') ?></textarea>
    </div>
    <button type="submit" class="btn btn-primary">Envoyer mon avis</button>
</form>

<script>
document.querySelectorAll('#ratingStars .rating-star').forEach(star => {
    star.addEventListener('click', function() {
        const v = parseInt(this.dataset.value);
        document.querySelector('input[name="rating"][value="' + v + '"]').checked = true;
        document.querySelectorAll('#ratingStars .rating-star').forEach((s, i) => {
            s.classList.toggle('bi-star-fill', (i + 1) <= v);
            s.classList.toggle('bi-star', (i + 1) > v);
        });
    });
});
</script>
