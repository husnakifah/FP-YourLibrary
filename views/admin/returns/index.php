<?php $route = 'admin/returns'; $placeholder = 'Cari anggota atau judul buku...'; require __DIR__ . '/../_toolbar.php'; ?>
<div class="panel mb-4">
    <h2 class="h5 serif">Menunggu pengembalian <span class="text-muted fs-6">(<?= count($active_loans) ?>)</span></h2>
    <?php if (!$active_loans): ?>
        <p class="empty-sm">Tidak ada buku yang sedang dipinjam.</p>
    <?php else: ?>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th>Anggota</th><th>Buku</th><th>Jatuh tempo</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
            <tbody>
            <?php foreach ($active_loans as $l): ?>
                <tr>
                    <td class="fw-semibold"><?= e($l['nama']) ?></td>
                    <td><?= e($l['titles']) ?> <span class="text-muted">×<?= (int) $l['qty'] ?></span></td>
                    <td><?= fmt_date($l['due_date']) ?></td>
                    <td><?= status_badge($l['status'], $l['due_date']) ?></td>
                    <td class="text-end">
                        <form method="post" action="<?= url('admin/loans/return') ?>" data-confirm="Tandai buku sudah dikembalikan?">
                            <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $l['id'] ?>">
                            <button class="btn btn-sm btn-grad">Terima pengembalian</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</div>
<div class="panel">
    <h2 class="h5 serif">Dikembalikan baru-baru ini</h2>
    <?php if (!$done): ?>
        <p class="empty-sm">Belum ada pengembalian.</p>
    <?php else: ?>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th>Anggota</th><th>Buku</th><th>Jatuh tempo</th><th>Status</th></tr></thead>
            <tbody>
            <?php foreach ($done as $l): ?>
                <tr><td><?= e($l['nama']) ?></td><td><?= e($l['titles']) ?></td><td><?= fmt_date($l['due_date']) ?></td><td><?= status_badge($l['status']) ?></td></tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</div>
