<span class="eyebrow">Akses akun</span>
<h1 class="serif auth-title">Selamat datang.</h1>
<p class="text-muted">Masuk untuk melanjutkan ke YourLibrary.</p>

<?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>

<form method="post" action="<?= url('login') ?>" novalidate data-validate>
    <?= csrf_field() ?>
    <div class="mb-3">
        <label class="form-label" for="email">Email</label>
        <input class="form-control" type="email" id="email" name="email" value="<?= old($old, 'email') ?>" placeholder="nama@email.com" required autofocus>
    </div>
    <div class="mb-4">
        <label class="form-label" for="password">Password</label>
        <div class="input-eye">
            <input class="form-control" type="password" id="password" name="password" placeholder="Masukkan password" required>
            <button type="button" class="eye" data-toggle-password="#password" aria-label="Tampilkan password"><i class="bi bi-eye"></i></button>
        </div>
    </div>
    <button class="btn btn-grad w-100 mb-2" name="as" value="member">Masuk</button>
    <button class="btn btn-outline-yl w-100" name="as" value="admin">Masuk sebagai Admin</button>
</form>
<p class="mt-4 text-muted">Belum punya akun? <a class="link-brand fw-semibold" href="<?= url('register') ?>">Daftar sekarang</a></p>
