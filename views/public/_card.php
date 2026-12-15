<?php /** @var array $b */ $c = cover_palette((int) $b['id']); $ready = (int) $b['stock'] > 0; ?>
<a class="book-card" href="<?= url('detail', ['id' => $b['id']]) ?>">
    <div class="book-tile" style="background: <?= $c[2] ?>">
        <span class="avail <?= $ready ? 'ok' : 'out' ?>"><?= $ready ? 'Tersedia' : 'Dipinjam' ?></span>
        <?= book_cover($b) ?>
    </div>
    <div class="book-meta">
        <small class="cat-label"><?= e($b['category_name'] ?? 'Tanpa kategori') ?></small>
        <h3><?= e($b['title']) ?></h3>
        <p><?= e($b['author']) ?></p>
        <span class="more">Lihat detail <i class="bi bi-arrow-right"></i></span>
    </div>
</a>
