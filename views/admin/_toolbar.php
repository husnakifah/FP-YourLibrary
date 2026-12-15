<?php /** @var string $route, string $q, ?string $addRoute, ?string $addLabel */ ?>
<div class="toolbar">
    <form class="d-flex gap-2 flex-grow-1" method="get" action="index.php">
        <input type="hidden" name="r" value="<?= e($route) ?>">
        <?php foreach (($keep ?? []) as $k => $v): ?><input type="hidden" name="<?= e($k) ?>" value="<?= e($v) ?>"><?php endforeach; ?>
        <input class="form-control" type="search" name="q" value="<?= e($q) ?>" placeholder="<?= e($placeholder ?? 'Cari...') ?>" aria-label="Cari">
        <button class="btn btn-soft"><i class="bi bi-search"></i></button>
    </form>
    <?php if (!empty($addRoute)): ?>
        <a class="btn btn-grad" href="<?= url($addRoute) ?>"><i class="bi bi-plus-lg me-1"></i><?= e($addLabel) ?></a>
    <?php endif; ?>
</div>
