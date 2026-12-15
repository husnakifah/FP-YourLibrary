<section class="page-hero">
    <div>
        <span class="eyebrow">Dashboard</span>
        <h1 class="serif">Halo, <?= e(explode(' ', auth_user()['nama'])[0]) ?>.</h1>
        <p>Ringkasan peminjamanmu ada di sini. Cari bacaan berikutnya di katalog.</p>
        <a class="btn btn-grad" href="<?= url('catalog') ?>">Jelajahi Katalog <i class="bi bi-arrow-right ms-1"></i></a>
    </div>
</section>

<div class="row g-3 mt-1">
    <?php foreach ([['Sedang dipinjam', $nBorrowed, 'book', 's3'], ['Menunggu persetujuan', $nPending, 'hourglass-split', 's4'], ['Selesai dibaca', $nDone, 'check2-circle', 's2']] as [$l, $n, $i, $c]): ?>
        <div class="col-md-4"><div class="stat <?= $c ?>"><i class="bi bi-<?= $i ?>"></i><div><div class="stat-n"><?= (int) $n ?></div><div class="stat-l"><?= $l ?></div></div></div></div>
    <?php endforeach; ?>
</div>

<section class="section">
    <h2 class="serif section-title">Peminjaman berjalan</h2>
    <?php if (!$running): ?>
        <p class="empty-sm">Belum ada peminjaman aktif. <a href="<?= url('catalog') ?>">Pilih buku</a> untuk memulai.</p>
    <?php else: ?>
        <div class="panel"><div class="table-responsive"><table class="table align-middle mb-0">
            <thead><tr><th>Buku</th><th>Jatuh tempo</th><th>Status</th></tr></thead>
            <tbody>
            <?php foreach ($running as $l): ?>
                <tr><td class="fw-semibold"><?= e($l['titles']) ?></td><td><?= $l['status'] === 'pending' ? 'Setelah disetujui' : fmt_date($l['due_date']) ?></td><td><?= status_badge($l['status'], $l['due_date']) ?></td></tr>
            <?php endforeach; ?>
            </tbody>
        </table></div></div>
    <?php endif; ?>
</section>

<?php if ($latest): ?>
<section class="section">
    <h2 class="serif section-title">Tersedia untuk dipinjam</h2>
    <div class="book-grid">
        <?php foreach ($latest as $b): require __DIR__ . '/../public/_card.php'; endforeach; ?>
    </div>
</section>
<?php endif; ?>
