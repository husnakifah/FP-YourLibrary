<div class="panel form-panel">
    <form method="post" action="<?= e($action) ?>" novalidate data-validate>
        <?= csrf_field() ?>
        <div class="mb-3">
            <label class="form-label" for="category_name">Nama kategori</label>
            <input class="form-control <?= isset($errors['category_name']) ? 'is-invalid' : '' ?>" id="category_name" name="category_name" maxlength="100" value="<?= old($old, 'category_name') ?>" required>
            <?php if (isset($errors['category_name'])): ?><div class="invalid-feedback"><?= e($errors['category_name']) ?></div><?php endif; ?>
        </div>
        <div class="mb-3">
            <label class="form-label" for="description">Deskripsi</label>
            <textarea class="form-control" id="description" name="description" rows="3"><?= old($old, 'description') ?></textarea>
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-grad">Simpan</button>
            <a class="btn btn-soft" href="<?= url('admin/categories') ?>">Batal</a>
        </div>
    </form>
</div>
