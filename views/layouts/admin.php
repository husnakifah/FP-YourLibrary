<?php
$active = $active ?? '';
$nav = [
    'dashboard' => ['admin/dashboard', 'speedometer2', 'Dashboard'],
    'books'     => ['admin/books', 'journal-bookmark', 'Data Buku'],
    'categories'=> ['admin/categories', 'tags', 'Kategori'],
    'members'   => ['admin/members', 'people', 'Data Anggota'],
    'loans'     => ['admin/loans', 'arrow-left-right', 'Peminjaman'],
    'returns'   => ['admin/returns', 'box-arrow-in-down', 'Pengembalian'],
];
$menu = function () use ($nav, $active) { ?>
    <a class="brand mb-4" href="<?= url('admin/dashboard') ?>"><span class="brand-mark"><i class="bi bi-book"></i></span>YourLibrary</a>
    <nav class="side-nav">
        <?php foreach ($nav as $key => [$route, $icon, $label]): ?>
            <a class="<?= $active === $key ? 'on' : '' ?>" href="<?= url($route) ?>"><i class="bi bi-<?= $icon ?>"></i><?= $label ?></a>
        <?php endforeach; ?>
        <a href="<?= url('catalog') ?>"><i class="bi bi-eye"></i>Lihat situs</a>
    </nav>
    <form method="post" action="<?= url('logout') ?>" class="mt-auto"><?= csrf_field() ?>
        <button class="side-logout"><i class="bi bi-box-arrow-right"></i>Logout</button>
    </form>
<?php };
?>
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
<title><?= e($title ?? 'Admin') ?> · Admin YourLibrary</title>
</head>
<body class="page-admin">
<div class="admin-shell">
    <aside class="sidebar d-none d-lg-flex"><?php $menu(); ?></aside>
    <div class="offcanvas offcanvas-start sidebar" id="sideMenu"><div class="d-flex flex-column h-100 p-3"><?php $menu(); ?></div></div>
    <div class="admin-main">
        <div class="admin-bar">
            <button class="btn btn-soft d-lg-none" data-bs-toggle="offcanvas" data-bs-target="#sideMenu" aria-label="Menu"><i class="bi bi-list"></i></button>
            <h1 class="h4 mb-0 serif"><?= e($title ?? '') ?></h1>
            <span class="ms-auto small text-muted"><i class="bi bi-person-circle me-1"></i><?= e(auth_user()['nama']) ?></span>
        </div>
        <div class="admin-body">
            <?php require __DIR__ . '/_flash.php'; ?>
            <?= $content ?>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/app.js"></script>
</body>
</html>
