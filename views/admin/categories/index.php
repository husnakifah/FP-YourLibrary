<div class="toolbar justify-content-end">
    <a class="btn btn-grad" href="<?= url('admin/categories/create') ?>"><i class="bi bi-plus-lg me-1"></i>Tambah kategori</a>
</div>
<div class="panel">
    <?php if (!$cats): ?>
        <p class="empty-sm">Belum ada kategori. Tambahkan kategori sebelum menambah buku.</p>
    <?php else: ?>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th>Kategori</th><th>Deskripsi</th><th class="text-end">Jumlah buku</th><th class="text-end">Aksi</th></tr></thead>
            <tbody>
            <?php foreach ($cats as $c): ?>
                <tr>
                    <td><span class="chip <?= cat_class((int) $c['id']) ?>"><?= e($c['category_name']) ?></span></td>
                    <td class="text-muted"><?= e($c['description'] ?: '-') ?></td>
                    <td class="text-end"><?= (int) $c['total_books'] ?></td>
                    <td class="text-end text-nowrap">
                        <a class="btn btn-sm btn-soft" href="<?= url('admin/categories/edit', ['id' => $c['id']]) ?>" title="Ubah"><i class="bi bi-pencil"></i></a>
                        <?php $id = $c['id']; $route = 'admin/categories/delete'; $what = 'kategori “' . $c['category_name'] . '”'; require __DIR__ . '/../_delete.php'; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</div>
