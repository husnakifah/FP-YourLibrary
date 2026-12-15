<?php
$cards = [
    ['Total buku', $books, 'journal-bookmark', 's0', 'admin/books'],
    ['Kategori', $cats, 'tags', 's1', 'admin/categories'],
    ['Anggota', $members, 'people', 's2', 'admin/members'],
    ['Sedang dipinjam', $stats['dipinjam'], 'arrow-left-right', 's3', 'admin/loans&status=dipinjam'],
    ['Menunggu persetujuan', $stats['pending'], 'hourglass-split', 's4', 'admin/loans&status=pending'],
    ['Terlambat', $stats['terlambat'], 'exclamation-triangle', 's5', 'admin/loans&status=terlambat'],
];
?>
<div class="row g-3 mb-4">
    <?php foreach ($cards as [$label, $n, $icon, $cls, $route]): ?>
        <div class="col-6 col-xl-4">
            <a class="stat <?= $cls ?>" href="index.php?r=<?= e($route) ?>">
                <i class="bi bi-<?= $icon ?>"></i>
                <div><div class="stat-n"><?= (int) $n ?></div><div class="stat-l"><?= $label ?></div></div>
            </a>
        </div>
    <?php endforeach; ?>
</div>

<div class="panel">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h5 serif mb-0">Peminjaman terbaru</h2>
        <a class="link-brand small" href="<?= url('admin/loans') ?>">Lihat semua</a>
    </div>
    <?php if (!$recent): ?>
        <p class="empty-sm">Belum ada peminjaman.</p>
    <?php else: ?>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th>Anggota</th><th>Buku</th><th>Jatuh tempo</th><th>Status</th></tr></thead>
            <tbody>
            <?php foreach ($recent as $l): ?>
                <tr>
                    <td><?= e($l['nama']) ?></td>
                    <td><?= e($l['titles']) ?></td>
                    <td><?= fmt_date($l['due_date']) ?></td>
                    <td><?= status_badge($l['status'], $l['due_date']) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</div>
