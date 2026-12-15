<section class="hero">
    <div class="hero-text">
        <span class="pill"><i class="bi bi-stars me-1"></i>Perpustakaan digital</span>
        <h1>Your Next <em>Favorite Story</em> Starts Here.</h1>
        <p>Temukan buku favoritmu, jelajahi berbagai pengetahuan, dan nikmati pengalaman membaca yang lebih mudah bersama YourLibrary.</p>
        <div class="d-flex flex-wrap gap-2">
            <a class="btn btn-grad btn-lg" href="<?= url('catalog') ?>">Jelajahi Katalog <i class="bi bi-arrow-right ms-1"></i></a>
            <?php if (!auth_user()): ?><a class="btn btn-light btn-lg" href="<?= url('register') ?>">Gabung Sekarang</a><?php endif; ?>
        </div>
    </div>
    <div class="hero-art" aria-hidden="true">
        <div class="hero-blob"></div>
        <div class="h-cover h1c"><?= book_cover(['id' => 0, 'title' => 'Langit Senja', 'author' => 'Penulis']) ?></div>
        <div class="h-cover h2c"><?= book_cover(['id' => 4, 'title' => 'Ombak Ungu', 'author' => 'Penulis']) ?></div>
        <div class="h-cover h3c"><?= book_cover(['id' => 5, 'title' => 'Bunga Liar', 'author' => 'Penulis']) ?></div>
    </div>
</section>

<section class="section">
    <div class="d-flex justify-content-between align-items-end flex-wrap gap-2">
        <div>
            <span class="eyebrow">Rak pilihan</span>
            <h2 class="serif section-title">Temukan Cerita Favoritmu</h2>
            <p class="text-muted mb-0">Koleksi terbaru dari berbagai kategori.</p>
        </div>
        <a class="link-brand" href="<?= url('catalog') ?>">Lihat semua buku <i class="bi bi-arrow-right ms-1"></i></a>
    </div>
    <?php $f = []; require __DIR__ . '/_filters.php'; ?>
    <?php if (!$latest): ?>
        <p class="empty">Belum ada buku di katalog.</p>
    <?php else: ?>
        <div class="book-grid">
            <?php foreach ($latest as $b): require __DIR__ . '/_card.php'; endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<section class="section">
    <span class="eyebrow">Mengapa YourLibrary</span>
    <h2 class="serif section-title">Lebih dekat dengan buku.</h2>
    <div class="row g-3 mt-1">
        <div class="col-md-4"><div class="feature f0"><i class="bi bi-book"></i><h3>Banyak pilihan bacaan</h3><p>Jelajahi berbagai genre dan temukan buku yang menarik minatmu.</p></div></div>
        <div class="col-md-4"><div class="feature f1"><i class="bi bi-arrow-right"></i><h3>Pinjam tanpa ribet</h3><p>Kirim permintaan pinjam langsung dari katalog.</p></div></div>
        <div class="col-md-4"><div class="feature f2"><i class="bi bi-calendar-check"></i><h3>Pantau dari satu tempat</h3><p>Cek status dan tenggat di riwayat peminjamanmu.</p></div></div>
    </div>
</section>
