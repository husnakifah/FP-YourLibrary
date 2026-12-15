<?php /** @var string $route, int $id, string $what */ ?>
<form method="post" action="<?= url($route) ?>" class="d-inline" data-confirm="Hapus <?= e($what) ?>? Tindakan ini tidak bisa dibatalkan.">
    <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $id ?>">
    <button class="btn btn-sm btn-outline-danger" title="Hapus"><i class="bi bi-trash"></i></button>
</form>
