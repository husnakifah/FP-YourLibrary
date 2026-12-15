<?php
$in = function (string $name, string $label, string $type = 'text', string $extra = '') use ($old, $errors) { ?>
    <label class="form-label" for="<?= $name ?>"><?= $label ?></label>
    <input class="form-control <?= isset($errors[$name]) ? 'is-invalid' : '' ?>" type="<?= $type ?>" id="<?= $name ?>" name="<?= $name ?>" value="<?= old($old, $name) ?>" <?= $extra ?> required>
    <?php if (isset($errors[$name])): ?><div class="invalid-feedback"><?= e($errors[$name]) ?></div><?php endif; ?>
<?php }; ?>
<div class="panel form-panel">
    <form method="post" action="<?= e($action) ?>" novalidate data-validate>
        <?= csrf_field() ?>
        <div class="row g-3">
            <div class="col-md-8"><?php $in('title', 'Judul', 'text', 'maxlength="100"'); ?></div>
            <div class="col-md-4">
                <label class="form-label" for="category_id">Kategori</label>
                <select class="form-select <?= isset($errors['category_id']) ? 'is-invalid' : '' ?>" id="category_id" name="category_id" required>
                    <option value="">Pilih kategori</option>
                    <?php foreach ($cats as $c): ?>
                        <option value="<?= (int) $c['id'] ?>" <?= (int) ($old['category_id'] ?? 0) === (int) $c['id'] ? 'selected' : '' ?>><?= e($c['category_name']) ?></option>
                    <?php endforeach; ?>
                </select>
                <?php if (isset($errors['category_id'])): ?><div class="invalid-feedback"><?= e($errors['category_id']) ?></div><?php endif; ?>
            </div>
            <div class="col-md-6"><?php $in('author', 'Penulis', 'text', 'maxlength="100"'); ?></div>
            <div class="col-md-6"><?php $in('publisher', 'Penerbit', 'text', 'maxlength="100"'); ?></div>
            <div class="col-md-6"><?php $in('year', 'Tahun terbit', 'number', 'min="1000" max="' . (date('Y') + 1) . '"'); ?></div>
            <div class="col-md-6"><?php $in('stock', 'Stok (eksemplar)', 'number', 'min="0"'); ?></div>
            <div class="col-12">
                <label class="form-label" for="description">Deskripsi</label>
                <textarea class="form-control" id="description" name="description" rows="4"><?= old($old, 'description') ?></textarea>
            </div>
        </div>
        <div class="d-flex gap-2 mt-4">
            <button class="btn btn-grad">Simpan</button>
            <a class="btn btn-soft" href="<?= url('admin/books') ?>">Batal</a>
        </div>
    </form>
</div>
