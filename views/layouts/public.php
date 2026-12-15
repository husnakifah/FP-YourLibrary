<?php $u = auth_user(); $active = $active ?? ''; ?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="assets/css/style.css" rel="stylesheet">
<title><?= e($title ?? APP_NAME) ?> · YourLibrary</title>
</head>
<body class="page-public">
<header class="yl-nav">
    <div class="container d-flex align-items-center justify-content-between gap-3">
        <a class="brand" href="<?= url() ?>"><span class="brand-mark"><i class="bi bi-book"></i></span>YourLibrary</a>
        <nav class="nav-links d-none d-md-flex">
            <a class="<?= $active === 'catalog' ? 'on' : '' ?>" href="<?= url('catalog') ?>">Katalog Buku</a>
            <a class="<?= $active === 'about' ? 'on' : '' ?>" href="<?= url('about') ?>">Tentang</a>
            <?php if ($u && !is_admin()): ?>
                <a class="<?= $active === 'dashboard' ? 'on' : '' ?>" href="<?= url('member/dashboard') ?>">Dashboard</a>
                <a class="<?= $active === 'history' ? 'on' : '' ?>" href="<?= url('member/history') ?>">Riwayat</a>
            <?php endif; ?>
        </nav>
        <div class="d-flex align-items-center gap-2">
            <?php if (!$u): ?>
                <a class="btn btn-link nav-login" href="<?= url('login') ?>">Masuk</a>
                <a class="btn btn-grad" href="<?= url('register') ?>">Gabung Sekarang</a>
            <?php else: ?>
                <div class="dropdown">
                    <button class="btn btn-soft dropdown-toggle" data-bs-toggle="dropdown"><i class="bi bi-person-circle me-1"></i><?= e(explode(' ', $u['nama'])[0]) ?></button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="<?= url(dashboard_route()) ?>">Dashboard</a></li>
                        <li><form method="post" action="<?= url('logout') ?>"><?= csrf_field() ?><button class="dropdown-item">Keluar</button></form></li>
                    </ul>
                </div>
            <?php endif; ?>
            <button class="btn btn-soft d-md-none" data-bs-toggle="offcanvas" data-bs-target="#menu" aria-label="Menu"><i class="bi bi-list"></i></button>
        </div>
    </div>
</header>
<div class="offcanvas offcanvas-end" id="menu">
    <div class="offcanvas-header"><strong>Menu</strong><button class="btn-close" data-bs-dismiss="offcanvas"></button></div>
    <div class="offcanvas-body d-grid gap-2 align-content-start">
        <a href="<?= url('catalog') ?>">Katalog Buku</a>
        <a href="<?= url('about') ?>">Tentang</a>
        <?php if ($u && !is_admin()): ?>
            <a href="<?= url('member/dashboard') ?>">Dashboard</a>
            <a href="<?= url('member/history') ?>">Riwayat</a>
        <?php endif; ?>
    </div>
</div>

<main class="container yl-main">
    <?php require __DIR__ . '/_flash.php'; ?>
    <?= $content ?>
</main>

<footer class="yl-footer">
    <div class="container d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">
        <a class="brand brand-sm" href="<?= url() ?>"><span class="brand-mark"><i class="bi bi-book"></i></span>YourLibrary</a>
        <span class="text-muted">Ruang baca digitalmu, di mana saja.</span>
        <span class="text-muted">© <?= date('Y') ?> YourLibrary</span>
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/app.js"></script>
</body>
</html>
