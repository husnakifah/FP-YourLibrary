<section class="page-hero">
    <div>
        <span class="eyebrow">Koleksi YourLibrary</span>
        <h1 class="serif">Jelajahi Katalog Buku</h1>
        <p>Temukan cerita baru, sudut pandang berbeda, dan ide yang tinggal lebih lama.</p>
    </div>
    <div class="ph-covers" aria-hidden="true">
        <?= book_cover(['id' => 3, 'title' => 'Ombak', 'author' => 'Penulis']) ?>
        <?= book_cover(['id' => 0, 'title' => 'Langit', 'author' => 'Penulis']) ?>
    </div>
</section>

<?php require __DIR__ . '/_filters.php'; ?>

<div class="d-flex justify-content-between align-items-baseline mt-4 mb-3">
    <h2 class="serif section-title mb-0">
        <?= $f['q'] !== '' ? 'Hasil untuk “' . e($f['q']) . '”' : 'Temukan Cerita Favoritmu' ?>
    </h2>
    <span class="small fw-semibold text-muted"><?= $total ?> buku ditemukan</span>
</div>

<?php if (!$books): ?>
    <div class="empty">
        <i class="bi bi-search"></i>
        <p>Tidak ada buku yang cocok. Coba kata kunci lain atau <a href="<?= url('catalog') ?>">reset pencarian</a>.</p>
    </div>
<?php else: ?>
    <div class="book-grid">
        <?php foreach ($books as $b): require __DIR__ . '/_card.php'; endforeach; ?>
    </div>
    <?= pager($total, $page, PER_PAGE, 'catalog', array_filter(['q' => $f['q'], 'category' => $f['category'], 'avail' => $f['avail']])) ?>
<?php endif; ?>
