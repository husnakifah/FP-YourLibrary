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
<title><?= e($title ?? '') ?> · YourLibrary</title>
</head>
<body class="page-auth">
<div class="container auth-top d-flex justify-content-between align-items-center">
    <a class="brand" href="<?= url() ?>"><span class="brand-mark"><i class="bi bi-book"></i></span>YourLibrary</a>
    <a class="link-brand" href="<?= url() ?>"><i class="bi bi-arrow-left me-1"></i>Kembali ke Beranda</a>
</div>
<main class="container auth-grid">
    <aside class="auth-art <?= e($artClass) ?>">
        <span class="pill"><i class="bi bi-stars me-1"></i><?= e($artBadge) ?></span>
        <h2><?= e($artTitle) ?></h2>
        <p><?= e($artText) ?></p>
        <div class="art-covers" aria-hidden="true">
            <?= book_cover(['id' => 0, 'title' => 'Langit Senja', 'author' => 'Penulis']) ?>
            <?= book_cover(['id' => 4, 'title' => 'Ombak', 'author' => 'Penulis']) ?>
            <?= book_cover(['id' => 5, 'title' => 'Bunga', 'author' => 'Penulis']) ?>
        </div>
    </aside>
    <section class="auth-form">
        <?php require __DIR__ . '/_flash.php'; ?>
        <?= $content ?>
        <p class="small text-muted mt-5 mb-0">© <?= date('Y') ?> YourLibrary</p>
    </section>
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/app.js"></script>
</body>
</html>
