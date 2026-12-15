<section class="page-hero">
    <div>
        <span class="eyebrow">Riwayat</span>
        <h1 class="serif">Riwayat Peminjaman</h1>
        <p>Semua pengajuan dan peminjamanmu, lengkap dengan status dan tenggatnya.</p>
    </div>
</section>
<div class="panel mt-3">
    <?php if (!$loans): ?>
        <p class="empty-sm">Belum ada riwayat. <a href="<?= url('catalog') ?>">Jelajahi katalog</a> dan ajukan buku pertamamu.</p>
    <?php else: ?>
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead><tr><th>Buku</th><th>Diajukan / dipinjam</th><th>Jatuh tempo</th><th>Status</th></tr></thead>
            <tbody>
            <?php foreach ($loans as $l): ?>
                <tr>
                    <td class="fw-semibold"><?= e($l['titles']) ?></td>
                    <td><?= fmt_date($l['loan_date']) ?></td>
                    <td><?= in_array($l['status'], ['pending', 'ditolak'], true) ? '-' : fmt_date($l['due_date']) ?></td>
                    <td><?= status_badge($l['status'], $l['due_date']) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</div>
