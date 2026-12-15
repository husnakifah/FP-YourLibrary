<?php /** @var array $cats, array $f */ ?>
<form class="search-bar" method="get" action="index.php">
    <input type="hidden" name="r" value="catalog">
    <?php if (!empty($f['category'])): ?><input type="hidden" name="category" value="<?= (int) $f['category'] ?>"><?php endif; ?>
    <?php if (!empty($f['avail'])): ?><input type="hidden" name="avail" value="<?= e($f['avail']) ?>"><?php endif; ?>
    <i class="bi bi-search"></i>
    <input type="search" name="q" value="<?= e($f['q'] ?? '') ?>" placeholder="Cari judul atau penulis buku..." aria-label="Cari buku">
    <button class="btn btn-grad">Cari buku <i class="bi bi-arrow-right ms-1"></i></button>
</form>
<div class="d-flex flex-wrap align-items-center gap-2 my-3">
    <?php $base = ['q' => $f['q'] ?? '', 'avail' => $f['avail'] ?? '']; ?>
    <a class="chip <?= empty($f['category']) ? 'on' : 'c-all' ?>" href="<?= e(url('catalog', array_filter($base))) ?>">Semua</a>
    <?php foreach ($cats as $c): ?>
        <a class="chip <?= cat_class((int) $c['id']) ?> <?= (int) ($f['category'] ?? 0) === (int) $c['id'] ? 'on' : '' ?>"
           href="<?= e(url('catalog', array_filter($base + ['category' => $c['id']]))) ?>"><?= e($c['category_name']) ?></a>
    <?php endforeach; ?>
    <form class="ms-auto d-flex gap-2 align-items-center" method="get" action="index.php">
        <input type="hidden" name="r" value="catalog">
        <input type="hidden" name="q" value="<?= e($f['q'] ?? '') ?>">
        <input type="hidden" name="category" value="<?= (int) ($f['category'] ?? 0) ?>">
        <select class="form-select form-select-sm filter-select" name="avail" onchange="this.form.submit()" aria-label="Ketersediaan">
            <option value="">Ketersediaan</option>
            <option value="ready" <?= ($f['avail'] ?? '') === 'ready' ? 'selected' : '' ?>>Tersedia</option>
            <option value="out" <?= ($f['avail'] ?? '') === 'out' ? 'selected' : '' ?>>Sedang dipinjam</option>
        </select>
        <?php if (($f['q'] ?? '') !== '' || !empty($f['category']) || !empty($f['avail'])): ?>
            <a class="link-brand small text-nowrap" href="<?= url('catalog') ?>">Reset pencarian</a>
        <?php endif; ?>
    </form>
</div>
