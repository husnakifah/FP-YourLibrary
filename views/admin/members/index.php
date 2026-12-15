<?php $route = 'admin/members'; $addRoute = 'admin/members/create'; $addLabel = 'Tambah anggota'; $placeholder = 'Cari nama atau email...'; require __DIR__ . '/../_toolbar.php'; ?>
<div class="panel">
    <?php if (!$members): ?>
        <p class="empty-sm">Belum ada anggota<?= $q !== '' ? ' yang cocok dengan “' . e($q) . '”' : '' ?>.</p>
    <?php else: ?>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th>Nama</th><th>Email</th><th>Terdaftar</th><th class="text-end">Aksi</th></tr></thead>
            <tbody>
            <?php foreach ($members as $m): ?>
                <tr>
                    <td class="fw-semibold"><?= e($m['nama']) ?></td>
                    <td><?= e($m['email']) ?></td>
                    <td><?= fmt_date($m['created_at'] ?? null) ?></td>
                    <td class="text-end text-nowrap">
                        <a class="btn btn-sm btn-soft" href="<?= url('admin/members/edit', ['id' => $m['id']]) ?>" title="Ubah"><i class="bi bi-pencil"></i></a>
                        <?php $id = $m['id']; $route = 'admin/members/delete'; $what = 'anggota “' . $m['nama'] . '”'; require __DIR__ . '/../_delete.php'; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?= pager($total, $page, ADMIN_PER_PAGE, 'admin/members', array_filter(['q' => $q])) ?>
    <?php endif; ?>
</div>
