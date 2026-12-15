<?php
$tabs = ['' => 'Semua', 'pending' => 'Menunggu (' . $stats['pending'] . ')', 'dipinjam' => 'Dipinjam (' . $stats['dipinjam'] . ')',
         'terlambat' => 'Terlambat (' . $stats['terlambat'] . ')', 'dikembalikan' => 'Dikembalikan', 'ditolak' => 'Ditolak'];
$route = 'admin/loans'; $q = $f['q']; $addRoute = 'admin/loans/create'; $addLabel = 'Catat peminjaman';
$placeholder = 'Cari anggota atau judul buku...'; $keep = array_filter(['status' => $f['status']]);
require __DIR__ . '/../_toolbar.php';
?>
<div class="d-flex flex-wrap gap-2 mb-3">
    <?php foreach ($tabs as $k => $label): ?>
        <a class="chip <?= $f['status'] === (string) $k ? 'on' : 'c-all' ?>" href="<?= e(url('admin/loans', array_filter(['status' => $k, 'q' => $f['q']]))) ?>"><?= e($label) ?></a>
    <?php endforeach; ?>
</div>
<div class="panel">
    <?php if (!$loans): ?>
        <p class="empty-sm">Tidak ada data peminjaman pada filter ini.</p>
    <?php else: ?>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th>Anggota</th><th>Buku</th><th>Pinjam</th><th>Jatuh tempo</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
            <tbody>
            <?php foreach ($loans as $l): ?>
                <tr>
                    <td class="fw-semibold"><?= e($l['nama']) ?><div class="small text-muted fw-normal"><?= e($l['email']) ?></div></td>
                    <td><?= e($l['titles']) ?> <span class="text-muted">×<?= (int) $l['qty'] ?></span></td>
                    <td><?= fmt_date($l['loan_date']) ?></td>
                    <td><?= $l['status'] === 'pending' || $l['status'] === 'ditolak' ? '-' : fmt_date($l['due_date']) ?></td>
                    <td><?= status_badge($l['status'], $l['due_date']) ?></td>
                    <td class="text-end text-nowrap">
                        <?php $post = function (string $r, string $label, string $cls, string $confirm = '') use ($l) { ?>
                            <form method="post" action="<?= url($r) ?>" class="d-inline" <?= $confirm ? 'data-confirm="' . e($confirm) . '"' : '' ?>>
                                <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $l['id'] ?>"><input type="hidden" name="back" value="admin/loans">
                                <button class="btn btn-sm btn-<?= $cls ?>"><?= $label ?></button>
                            </form>
                        <?php }; ?>
                        <?php if ($l['status'] === 'pending'): ?>
                            <?php $post('admin/loans/approve', 'Setujui', 'success'); $post('admin/loans/reject', 'Tolak', 'outline-danger', 'Tolak pengajuan ini?'); ?>
                        <?php elseif ($l['status'] === 'dipinjam'): ?>
                            <?php $post('admin/loans/return', 'Kembalikan', 'grad', 'Tandai buku sudah dikembalikan?'); ?>
                        <?php else: ?>
                            <?php $post('admin/loans/delete', '<i class="bi bi-trash"></i>', 'outline-danger', 'Hapus data peminjaman ini?'); ?>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?= pager($total, $page, ADMIN_PER_PAGE, 'admin/loans', array_filter(['status' => $f['status'], 'q' => $f['q']])) ?>
    <?php endif; ?>
</div>
