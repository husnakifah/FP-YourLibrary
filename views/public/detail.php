<?php $c = cover_palette((int) $book['id']); $ready = (int) $book['stock'] > 0; $u = auth_user(); ?>
<a class="link-brand d-inline-block mb-3" href="<?= url('catalog') ?>"><i class="bi bi-arrow-left me-1"></i>Kembali ke katalog</a>
<section class="detail">
    <div class="detail-art" style="background: linear-gradient(135deg, <?= $c[2] ?>, #f3f0ff)">
        <?= book_cover($book) ?>
    </div>
    <div>
        <div class="d-flex flex-wrap gap-2 mb-3">
            <span class="chip <?= cat_class((int) $book['category_id']) ?>"><?= e($book['category_name'] ?? 'Tanpa kategori') ?></span>
            <span class="avail-pill <?= $ready ? 'ok' : 'out' ?>"><?= $ready ? 'Tersedia · ' . (int) $book['stock'] . ' eksemplar' : 'Sedang dipinjam' ?></span>
        </div>
        <h1 class="serif detail-title"><?= e($book['title']) ?></h1>
        <p class="lead text-muted"><?= e($book['author']) ?></p>
        <dl class="facts">
            <div><dt>Penerbit</dt><dd><?= e($book['publisher']) ?></dd></div>
            <div><dt>Tahun terbit</dt><dd><?= e(book_year($book['year'])) ?></dd></div>
        </dl>
        <h2 class="h6 fw-bold mt-4">Tentang buku ini</h2>
        <p class="text-muted"><?= $book['description'] ? nl2br(e($book['description'])) : 'Deskripsi belum tersedia.' ?></p>
        <p class="small text-muted"><i class="bi bi-clock me-1"></i>Masa pinjam hingga <?= LOAN_DAYS ?> hari setelah disetujui.</p>

        <?php if (!$u): ?>
            <a class="btn btn-grad btn-lg" href="<?= url('login') ?>">Masuk untuk meminjam</a>
        <?php elseif (is_admin()): ?>
            <a class="btn btn-soft" href="<?= url('admin/books/edit', ['id' => $book['id']]) ?>"><i class="bi bi-pencil me-1"></i>Ubah buku ini</a>
        <?php elseif ($requested): ?>
            <a class="btn btn-soft btn-lg" href="<?= url('member/history') ?>"><i class="bi bi-check2-circle me-1"></i>Sudah diajukan · lihat riwayat</a>
        <?php elseif (!$ready): ?>
            <button class="btn btn-secondary btn-lg" disabled>Stok sedang habis</button>
        <?php else: ?>
            <form method="post" action="<?= url('loans/request') ?>">
                <?= csrf_field() ?><input type="hidden" name="book_id" value="<?= (int) $book['id'] ?>">
                <button class="btn btn-grad btn-lg">Ajukan Peminjaman <i class="bi bi-arrow-right ms-1"></i></button>
            </form>
        <?php endif; ?>
    </div>
</section>

<?php if ($related): ?>
<section class="section">
    <span class="eyebrow">Lanjutkan penjelajahan</span>
    <div class="d-flex justify-content-between align-items-end mb-3">
        <h2 class="serif section-title mb-0">Cerita lain untukmu</h2>
        <a class="link-brand" href="<?= url('catalog') ?>">Semua buku <i class="bi bi-arrow-right ms-1"></i></a>
    </div>
    <div class="row g-3">
        <?php foreach ($related as $r): $rc = cover_palette((int) $r['id']); ?>
            <div class="col-md-4">
                <a class="related" style="background: <?= $rc[2] ?>" href="<?= url('detail', ['id' => $r['id']]) ?>">
                    <?= book_cover($r) ?>
                    <div><small class="cat-label"><?= e($r['category_name'] ?? '') ?></small><h3><?= e($r['title']) ?></h3><p><?= e($r['author']) ?></p></div>
                </a>
            </div>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>
