<div class="panel form-panel">
    <form method="post" action="<?= e($action) ?>" novalidate data-validate>
        <?= csrf_field() ?>
        <?php foreach ([['nama', 'Nama lengkap', 'text'], ['email', 'Email', 'email']] as [$n, $l, $t]): ?>
            <div class="mb-3">
                <label class="form-label" for="<?= $n ?>"><?= $l ?></label>
                <input class="form-control <?= isset($errors[$n]) ? 'is-invalid' : '' ?>" type="<?= $t ?>" id="<?= $n ?>" name="<?= $n ?>" value="<?= old($old, $n) ?>" required>
                <?php if (isset($errors[$n])): ?><div class="invalid-feedback"><?= e($errors[$n]) ?></div><?php endif; ?>
            </div>
        <?php endforeach; ?>
        <div class="mb-3">
            <label class="form-label" for="password">Password<?= $editing ? ' (kosongkan jika tidak diubah)' : '' ?></label>
            <div class="input-eye">
                <input class="form-control <?= isset($errors['password']) ? 'is-invalid' : '' ?>" type="password" id="password" name="password" placeholder="Minimal 8 karakter" <?= $editing ? '' : 'required' ?>>
                <button type="button" class="eye" data-toggle-password="#password" aria-label="Tampilkan password"><i class="bi bi-eye"></i></button>
            </div>
            <?php if (isset($errors['password'])): ?><div class="invalid-feedback d-block"><?= e($errors['password']) ?></div><?php endif; ?>
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-grad">Simpan</button>
            <a class="btn btn-soft" href="<?= url('admin/members') ?>">Batal</a>
        </div>
    </form>
</div>
