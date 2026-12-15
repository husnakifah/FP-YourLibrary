<?php
$field = function (string $name, string $label, string $type, string $ph, bool $eye = false) use ($old, $errors) { ?>
    <div class="mb-3">
        <label class="form-label" for="<?= $name ?>"><?= $label ?></label>
        <div class="<?= $eye ? 'input-eye' : '' ?>">
            <input class="form-control <?= isset($errors[$name]) ? 'is-invalid' : '' ?>" type="<?= $type ?>" id="<?= $name ?>" name="<?= $name ?>"
                   value="<?= $type === 'password' ? '' : old($old, $name) ?>" placeholder="<?= $ph ?>" required>
            <?php if ($eye): ?><button type="button" class="eye" data-toggle-password="#<?= $name ?>" aria-label="Tampilkan password"><i class="bi bi-eye"></i></button><?php endif; ?>
            <?php if (isset($errors[$name])): ?><div class="invalid-feedback d-block"><?= e($errors[$name]) ?></div><?php endif; ?>
        </div>
    </div>
<?php }; ?>
<span class="eyebrow">Akun pembaca</span>
<h1 class="serif auth-title">Buat akun baru.</h1>
<p class="text-muted">Isi data berikut untuk mulai menjelajahi katalog.</p>

<form method="post" action="<?= url('register') ?>" novalidate data-validate>
    <?= csrf_field() ?>
    <?php $field('nama', 'Nama Lengkap', 'text', 'Nama lengkapmu'); ?>
    <?php $field('email', 'Email', 'email', 'nama@email.com'); ?>
    <?php $field('password', 'Password', 'password', 'Minimal 8 karakter', true); ?>
    <?php $field('confirm', 'Konfirmasi Password', 'password', 'Ulangi password', true); ?>
    <button class="btn btn-grad w-100 mt-2">Daftar Sekarang</button>
</form>
<p class="mt-4 text-muted">Sudah punya akun? <a class="link-brand fw-semibold" href="<?= url('login') ?>">Masuk</a></p>
