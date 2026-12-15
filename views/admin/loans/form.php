<div class="panel form-panel">
    <p class="text-muted">Peminjaman yang dicatat petugas langsung berstatus dipinjam, stok berkurang, dan jatuh tempo <?= LOAN_DAYS ?> hari dari hari ini.</p>
    <form method="post" action="<?= url('admin/loans/store') ?>" novalidate data-validate>
        <?= csrf_field() ?>
        <div class="mb-3">
            <label class="form-label" for="user_id">Anggota</label>
            <select class="form-select <?= isset($errors['user_id']) ? 'is-invalid' : '' ?>" id="user_id" name="user_id" required>
                <option value="">Pilih anggota</option>
                <?php foreach ($members as $m): ?>
                    <option value="<?= (int) $m['id'] ?>" <?= (int) ($old['user_id'] ?? 0) === (int) $m['id'] ? 'selected' : '' ?>><?= e($m['nama']) ?> · <?= e($m['email']) ?></option>
                <?php endforeach; ?>
            </select>
            <?php if (isset($errors['user_id'])): ?><div class="invalid-feedback"><?= e($errors['user_id']) ?></div><?php endif; ?>
        </div>
        <div class="mb-3">
            <label class="form-label" for="book_id">Buku (hanya yang stoknya tersedia)</label>
            <select class="form-select <?= isset($errors['book_id']) ? 'is-invalid' : '' ?>" id="book_id" name="book_id" required>
                <option value="">Pilih buku</option>
                <?php foreach ($books as $b): ?>
                    <option value="<?= (int) $b['id'] ?>" <?= (int) ($old['book_id'] ?? 0) === (int) $b['id'] ? 'selected' : '' ?>><?= e($b['title']) ?> (stok <?= (int) $b['stock'] ?>)</option>
                <?php endforeach; ?>
            </select>
            <?php if (isset($errors['book_id'])): ?><div class="invalid-feedback"><?= e($errors['book_id']) ?></div><?php endif; ?>
        </div>
        <div class="mb-4">
            <label class="form-label" for="quantity">Jumlah</label>
            <input class="form-control <?= isset($errors['quantity']) ? 'is-invalid' : '' ?>" type="number" id="quantity" name="quantity" min="1" max="5" value="<?= old($old, 'quantity', '1') ?>" required>
            <?php if (isset($errors['quantity'])): ?><div class="invalid-feedback"><?= e($errors['quantity']) ?></div><?php endif; ?>
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-grad">Catat peminjaman</button>
            <a class="btn btn-soft" href="<?= url('admin/loans') ?>">Batal</a>
        </div>
    </form>
</div>
