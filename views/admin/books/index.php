<?php $route = 'admin/books'; $addRoute = 'admin/books/create'; $addLabel = 'Tambah buku'; $placeholder = 'Cari judul atau penulis...'; require __DIR__ . '/../_toolbar.php'; ?>
<div class="panel">
    <?php if (!$books): ?>
        <p class="empty-sm">Belum ada buku<?= $q !== '' ? ' yang cocok dengan “' . e($q) . '”' : '' ?>.</p>
    <?php else: ?>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th>Judul</th><th>Penulis</th><th>Kategori</th><th>Tahun</th><th class="text-end">Stok</th><th class="text-end">Aksi</th></tr></thead>
            <tbody>
            <?php foreach ($books as $b): ?>
                <tr>
                    <td class="fw-semibold"><?= e($b['title']) ?><div class="small text-muted fw-normal"><?= e($b['publisher']) ?></div></td>
                    <td><?= e($b['author']) ?></td>
                    <td><span class="chip <?= cat_class((int) $b['category_id']) ?>"><?= e($b['category_name'] ?? '-') ?></span></td>
                    <td><?= e(book_year($b['year'])) ?></td>
                    <td class="text-end"><span class="badge text-bg-<?= $b['stock'] > 0 ? 'success' : 'danger' ?>"><?= (int) $b['stock'] ?></span></td>
                    <td class="text-end text-nowrap">
                        <a class="btn btn-sm btn-soft" href="<?= url('admin/books/edit', ['id' => $b['id']]) ?>" title="Ubah"><i class="bi bi-pencil"></i></a>
                        <?php $id = $b['id']; $route = 'admin/books/delete'; $what = 'buku “' . $b['title'] . '”'; require __DIR__ . '/../_delete.php'; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?= pager($total, $page, ADMIN_PER_PAGE, 'admin/books', array_filter(['q' => $q])) ?>
    <?php endif; ?>
</div>
