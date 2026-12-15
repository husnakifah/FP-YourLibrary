<?php foreach (flashes() as [$type, $msg]): ?>
    <div class="alert alert-<?= e($type) ?> alert-dismissible fade show yl-alert" role="alert">
        <?= e($msg) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
<?php endforeach; ?>
