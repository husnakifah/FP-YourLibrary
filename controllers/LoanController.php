<?php
declare(strict_types=1);

class LoanController
{
    /** Menjalankan aksi model, menampilkan pesan, lalu kembali ke halaman asal. */
    private static function run(callable $fn, string $okMessage, string $backRoute, array $backParams = []): void
    {
        try {
            $fn();
            flash('success', $okMessage);
        } catch (RuntimeException $e) {
            flash('danger', $e->getMessage());
        }
        redirect($backRoute, $backParams);
    }

    /* ===== Anggota ===== */
    public static function request(): void
    {
        $bookId = (int) ($_POST['book_id'] ?? 0);
        $user = auth_user();
        if (Loan::hasActive((int) $user['id'], $bookId)) {
            flash('warning', 'Kamu sudah mengajukan atau sedang meminjam buku ini.');
            redirect('detail', ['id' => $bookId]);
        }
        self::run(fn() => Loan::create((int) $user['id'], $bookId, 1, false), 'Pengajuan terkirim. Petugas akan memprosesnya.', 'member/history');
    }

    public static function history(): void
    {
        view('member/history', ['title' => 'Riwayat peminjaman', 'active' => 'history', 'loans' => Loan::byUser((int) auth_user()['id'])]);
    }

    /* ===== Admin: Peminjaman ===== */
    public static function index(): void
    {
        $f = ['status' => (string) ($_GET['status'] ?? ''), 'q' => trim((string) ($_GET['q'] ?? ''))];
        $page = current_page();
        [$loans, $total] = Loan::list($f, $page, ADMIN_PER_PAGE);
        view('admin/loans/index', ['title' => 'Peminjaman', 'active' => 'loans', 'loans' => $loans, 'total' => $total, 'f' => $f, 'page' => $page, 'stats' => Loan::stats()], 'admin');
    }

    public static function create(): void
    {
        [$books] = Book::search(['avail' => 'ready'], 1, 500);
        view('admin/loans/form', ['title' => 'Catat Peminjaman', 'active' => 'loans', 'old' => [], 'errors' => [], 'members' => User::allMembers(), 'books' => $books], 'admin');
    }

    public static function store(): void
    {
        $memberId = (int) ($_POST['user_id'] ?? 0);
        $bookId = (int) ($_POST['book_id'] ?? 0);
        $qty = (int) ($_POST['quantity'] ?? 0);
        $errors = [];
        $member = User::find($memberId);
        if (!$member || $member['role'] !== 'member') {
            $errors['user_id'] = 'Pilih anggota.';
        }
        if (!Book::find($bookId)) {
            $errors['book_id'] = 'Pilih buku.';
        }
        if ($qty < 1 || $qty > 5) {
            $errors['quantity'] = 'Jumlah 1–5 eksemplar.';
        }
        if (!$errors) {
            try {
                Loan::create($memberId, $bookId, $qty, true);
                flash('success', 'Peminjaman dicatat. Jatuh tempo ' . LOAN_DAYS . ' hari lagi.');
                redirect('admin/loans');
            } catch (RuntimeException $e) {
                $errors['book_id'] = $e->getMessage();
            }
        }
        [$books] = Book::search(['avail' => 'ready'], 1, 500);
        view('admin/loans/form', ['title' => 'Catat Peminjaman', 'active' => 'loans', 'old' => $_POST, 'errors' => $errors, 'members' => User::allMembers(), 'books' => $books], 'admin');
    }

    public static function approve(): void
    {
        self::run(fn() => Loan::approve((int) ($_POST['id'] ?? 0)), 'Pengajuan disetujui, stok dikurangi.', 'admin/loans');
    }

    public static function reject(): void
    {
        self::run(fn() => Loan::reject((int) ($_POST['id'] ?? 0)), 'Pengajuan ditolak.', 'admin/loans');
    }

    public static function returnBook(): void
    {
        self::run(fn() => Loan::returnLoan((int) ($_POST['id'] ?? 0)), 'Buku dikembalikan, stok bertambah.', ($_POST['back'] ?? '') === 'admin/loans' ? 'admin/loans' : 'admin/returns');
    }

    public static function delete(): void
    {
        self::run(fn() => Loan::delete((int) ($_POST['id'] ?? 0)), 'Data peminjaman dihapus.', 'admin/loans');
    }

    /* ===== Admin: Pengembalian ===== */
    public static function returns(): void
    {
        $q = trim((string) ($_GET['q'] ?? ''));
        [$active] = Loan::list(['status' => 'dipinjam', 'q' => $q], 1, 100);
        [$done] = Loan::list(['status' => 'dikembalikan', 'q' => $q], 1, 10);
        view('admin/returns/index', ['title' => 'Pengembalian', 'active' => 'returns', 'active_loans' => $active, 'done' => $done, 'q' => $q], 'admin');
    }
}
