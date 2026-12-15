<?php
declare(strict_types=1);

class BookController
{
    /* ===== Halaman publik ===== */
    public static function home(): void
    {
        [$latest] = Book::search([], 1, 4);
        view('public/home', ['title' => 'Perpustakaan digital', 'active' => 'home', 'latest' => $latest, 'cats' => Category::all()]);
    }

    public static function catalog(): void
    {
        $f = [
            'q'        => trim((string) ($_GET['q'] ?? '')),
            'category' => (int) ($_GET['category'] ?? 0),
            'avail'    => in_array($_GET['avail'] ?? '', ['ready', 'out'], true) ? $_GET['avail'] : '',
        ];
        $page = current_page();
        [$books, $total] = Book::search($f, $page, PER_PAGE);
        view('public/catalog', [
            'title' => 'Katalog buku', 'active' => 'catalog', 'books' => $books, 'total' => $total,
            'f' => $f, 'page' => $page, 'cats' => Category::all(),
        ]);
    }

    public static function detail(): void
    {
        $book = Book::find((int) ($_GET['id'] ?? 0));
        if (!$book) {
            flash('warning', 'Buku tidak ditemukan.');
            redirect('catalog');
        }
        $user = auth_user();
        view('public/detail', [
            'title' => $book['title'], 'active' => 'catalog', 'book' => $book,
            'related' => Book::related($book['category_id'] ? (int) $book['category_id'] : null, (int) $book['id']),
            'requested' => $user && !is_admin() && Loan::hasActive((int) $user['id'], (int) $book['id']),
        ]);
    }

    public static function about(): void
    {
        view('public/about', ['title' => 'Tentang', 'active' => 'about']);
    }

    /* ===== Admin: Data Buku ===== */
    public static function index(): void
    {
        $q = trim((string) ($_GET['q'] ?? ''));
        $page = current_page();
        [$books, $total] = Book::search(['q' => $q], $page, ADMIN_PER_PAGE);
        view('admin/books/index', ['title' => 'Data Buku', 'active' => 'books', 'books' => $books, 'total' => $total, 'q' => $q, 'page' => $page], 'admin');
    }

    public static function create(): void
    {
        self::form('Tambah Buku', [], [], url('admin/books/store'));
    }

    public static function edit(): void
    {
        $book = Book::find((int) ($_GET['id'] ?? 0));
        if (!$book) {
            flash('warning', 'Buku tidak ditemukan.');
            redirect('admin/books');
        }
        $book['year'] = book_year($book['year']);
        self::form('Ubah Buku', $book, [], url('admin/books/update', ['id' => $book['id']]));
    }

    private static function form(string $title, array $old, array $errors, string $action): void
    {
        view('admin/books/form', ['title' => $title, 'active' => 'books', 'old' => $old, 'errors' => $errors, 'action' => $action, 'cats' => Category::all()], 'admin');
    }

    private static function validate(array $in): array
    {
        $e = [];
        $d = [
            'title'       => trim((string) ($in['title'] ?? '')),
            'author'      => trim((string) ($in['author'] ?? '')),
            'publisher'   => trim((string) ($in['publisher'] ?? '')),
            'year'        => trim((string) ($in['year'] ?? '')),
            'stock'       => trim((string) ($in['stock'] ?? '')),
            'description' => trim((string) ($in['description'] ?? '')),
            'category_id' => (int) ($in['category_id'] ?? 0),
        ];
        foreach (['title' => 'Judul', 'author' => 'Penulis', 'publisher' => 'Penerbit'] as $k => $label) {
            if ($d[$k] === '' || mb_strlen($d[$k]) > 100) {
                $e[$k] = "$label wajib diisi (maksimal 100 karakter).";
            }
        }
        if (!ctype_digit($d['year']) || (int) $d['year'] < 1000 || (int) $d['year'] > (int) date('Y') + 1) {
            $e['year'] = 'Tahun terbit tidak valid.';
        }
        if (!ctype_digit($d['stock'])) {
            $e['stock'] = 'Stok harus berupa angka 0 atau lebih.';
        }
        if (!Category::find($d['category_id'])) {
            $e['category_id'] = 'Pilih kategori.';
        }
        if (!$e) {
            $d['year'] = $d['year'] . '-01-01';
            $d['stock'] = (int) $d['stock'];
        }
        return [$e, $d];
    }

    public static function store(): void
    {
        [$errors, $data] = self::validate($_POST);
        if ($errors) {
            self::form('Tambah Buku', $_POST, $errors, url('admin/books/store'));
            return;
        }
        Book::create($data);
        flash('success', 'Buku berhasil ditambahkan.');
        redirect('admin/books');
    }

    public static function update(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        if (!Book::find($id)) {
            redirect('admin/books');
        }
        [$errors, $data] = self::validate($_POST);
        if ($errors) {
            self::form('Ubah Buku', $_POST, $errors, url('admin/books/update', ['id' => $id]));
            return;
        }
        Book::update($id, $data);
        flash('success', 'Data buku diperbarui.');
        redirect('admin/books');
    }

    public static function delete(): void
    {
        if (Book::delete((int) ($_POST['id'] ?? 0))) {
            flash('success', 'Buku dihapus.');
        } else {
            flash('danger', 'Buku tidak bisa dihapus karena sudah punya riwayat peminjaman.');
        }
        redirect('admin/books');
    }
}
