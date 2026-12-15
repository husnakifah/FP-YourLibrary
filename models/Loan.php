<?php
declare(strict_types=1);

/**
 * Peminjaman = loans (header) + loan_details (buku yang dipinjam).
 * Alur status: pending -> dipinjam -> dikembalikan, atau pending -> ditolak.
 * Stok buku berkurang saat disetujui (dipinjam) dan bertambah saat dikembalikan.
 */
class Loan
{
    private const FROM = 'FROM loans l
        JOIN users u ON u.id = l.user_id
        JOIN loan_details ld ON ld.loan_id = l.id
        JOIN books b ON b.id = ld.book_id';

    private const COLS = 'l.*, u.nama, u.email,
        GROUP_CONCAT(b.title SEPARATOR ", ") AS titles,
        SUM(ld.quantity) AS qty, SUM(ld.returned_quantity) AS returned';

    /** Filter: status (pending|dipinjam|terlambat|dikembalikan|ditolak), q. */
    public static function list(array $f, int $page, int $per): array
    {
        $w = [];
        $p = [];
        $s = $f['status'] ?? '';
        if ($s === 'terlambat') {
            $w[] = "l.status = 'dipinjam' AND l.due_date < CURDATE()";
        } elseif (in_array($s, ['pending', 'dipinjam', 'dikembalikan', 'ditolak'], true)) {
            $w[] = 'l.status = :s';
            $p['s'] = $s;
        }
        if (($f['q'] ?? '') !== '') {
            $w[] = '(u.nama LIKE :q1 OR b.title LIKE :q2)';
            $p['q1'] = $p['q2'] = '%' . $f['q'] . '%';
        }
        $where = $w ? 'WHERE ' . implode(' AND ', $w) : '';

        $st = db()->prepare('SELECT COUNT(DISTINCT l.id) ' . self::FROM . " $where");
        $st->execute($p);
        $total = (int) $st->fetchColumn();

        $off = max(0, ($page - 1) * $per);
        $st = db()->prepare(
            'SELECT ' . self::COLS . ' ' . self::FROM . " $where
             GROUP BY l.id, u.nama, u.email ORDER BY l.id DESC LIMIT $per OFFSET $off"
        );
        $st->execute($p);
        return [$st->fetchAll(), $total];
    }

    public static function byUser(int $userId, ?string $onlyStatus = null): array
    {
        $sql = 'SELECT ' . self::COLS . ' ' . self::FROM . ' WHERE l.user_id = :u';
        $p = ['u' => $userId];
        if ($onlyStatus) {
            $sql .= ' AND l.status = :s';
            $p['s'] = $onlyStatus;
        }
        $st = db()->prepare($sql . ' GROUP BY l.id, u.nama, u.email ORDER BY l.id DESC LIMIT 100');
        $st->execute($p);
        return $st->fetchAll();
    }

    public static function recent(int $limit = 6): array
    {
        return db()->query(
            'SELECT ' . self::COLS . ' ' . self::FROM . " GROUP BY l.id, u.nama, u.email ORDER BY l.id DESC LIMIT $limit"
        )->fetchAll();
    }

    public static function stats(): array
    {
        $s = ['pending' => 0, 'dipinjam' => 0, 'dikembalikan' => 0, 'ditolak' => 0];
        foreach (db()->query('SELECT status, COUNT(*) AS n FROM loans GROUP BY status') as $r) {
            $s[$r['status']] = (int) $r['n'];
        }
        $s['terlambat'] = (int) db()->query("SELECT COUNT(*) FROM loans WHERE status = 'dipinjam' AND due_date < CURDATE()")->fetchColumn();
        return $s;
    }

    public static function hasActive(int $userId, int $bookId): bool
    {
        $st = db()->prepare(
            "SELECT COUNT(*) FROM loans l JOIN loan_details ld ON ld.loan_id = l.id
             WHERE l.user_id = ? AND ld.book_id = ? AND l.status IN ('pending', 'dipinjam')"
        );
        $st->execute([$userId, $bookId]);
        return (bool) $st->fetchColumn();
    }

    /**
     * Membuat peminjaman satu buku.
     * $approved = true  -> langsung dipinjam (input petugas), stok dikurangi.
     * $approved = false -> pending (pengajuan anggota), stok belum berubah.
     */
    public static function create(int $userId, int $bookId, int $qty, bool $approved): int
    {
        $pdo = db();
        $pdo->beginTransaction();
        try {
            $st = $pdo->prepare('SELECT title, stock FROM books WHERE id = ? FOR UPDATE');
            $st->execute([$bookId]);
            $book = $st->fetch();
            if (!$book) {
                throw new RuntimeException('Buku tidak ditemukan.');
            }
            if ($book['stock'] < $qty) {
                throw new RuntimeException('Stok "' . $book['title'] . '" tidak mencukupi.');
            }
            if ($approved) {
                $pdo->prepare('UPDATE books SET stock = stock - ? WHERE id = ?')->execute([$qty, $bookId]);
            }
            $days = (int) LOAN_DAYS;
            $pdo->prepare(
                "INSERT INTO loans (loan_date, due_date, status, user_id)
                 VALUES (CURDATE(), DATE_ADD(CURDATE(), INTERVAL $days DAY), ?, ?)"
            )->execute([$approved ? 'dipinjam' : 'pending', $userId]);
            $loanId = (int) $pdo->lastInsertId();
            $pdo->prepare('INSERT INTO loan_details (book_id, loan_id, quantity, returned_quantity) VALUES (?, ?, ?, 0)')
                ->execute([$bookId, $loanId, $qty]);
            $pdo->commit();
            return $loanId;
        } catch (Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    private static function lockDetails(PDO $pdo, int $loanId, string $expectedStatus): void
    {
        $st = $pdo->prepare('SELECT status FROM loans WHERE id = ? FOR UPDATE');
        $st->execute([$loanId]);
        $status = $st->fetchColumn();
        if ($status === false) {
            throw new RuntimeException('Data peminjaman tidak ditemukan.');
        }
        if ($status !== $expectedStatus) {
            throw new RuntimeException('Status peminjaman sudah berubah, muat ulang halaman.');
        }
    }

    private static function details(PDO $pdo, int $loanId): array
    {
        $st = $pdo->prepare(
            'SELECT ld.book_id, ld.quantity, ld.returned_quantity, b.title, b.stock
             FROM loan_details ld JOIN books b ON b.id = ld.book_id WHERE ld.loan_id = ? FOR UPDATE'
        );
        $st->execute([$loanId]);
        return $st->fetchAll();
    }

    /** Setujui pengajuan: stok dikurangi, masa pinjam dihitung dari hari ini. */
    public static function approve(int $id): void
    {
        $pdo = db();
        $pdo->beginTransaction();
        try {
            self::lockDetails($pdo, $id, 'pending');
            foreach (self::details($pdo, $id) as $d) {
                if ($d['stock'] < $d['quantity']) {
                    throw new RuntimeException('Stok "' . $d['title'] . '" tidak mencukupi.');
                }
                $pdo->prepare('UPDATE books SET stock = stock - ? WHERE id = ?')->execute([$d['quantity'], $d['book_id']]);
            }
            $days = (int) LOAN_DAYS;
            $pdo->prepare("UPDATE loans SET status = 'dipinjam', loan_date = CURDATE(), due_date = DATE_ADD(CURDATE(), INTERVAL $days DAY) WHERE id = ?")
                ->execute([$id]);
            $pdo->commit();
        } catch (Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    public static function reject(int $id): void
    {
        $pdo = db();
        $pdo->beginTransaction();
        try {
            self::lockDetails($pdo, $id, 'pending');
            $pdo->prepare("UPDATE loans SET status = 'ditolak' WHERE id = ?")->execute([$id]);
            $pdo->commit();
        } catch (Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    /** Pengembalian: stok bertambah, returned_quantity dilunasi, status dikembalikan. */
    public static function returnLoan(int $id): void
    {
        $pdo = db();
        $pdo->beginTransaction();
        try {
            self::lockDetails($pdo, $id, 'dipinjam');
            foreach (self::details($pdo, $id) as $d) {
                $back = (int) $d['quantity'] - (int) $d['returned_quantity'];
                $pdo->prepare('UPDATE books SET stock = stock + ? WHERE id = ?')->execute([$back, $d['book_id']]);
                $pdo->prepare('UPDATE loan_details SET returned_quantity = quantity WHERE loan_id = ? AND book_id = ?')
                    ->execute([$id, $d['book_id']]);
            }
            $pdo->prepare("UPDATE loans SET status = 'dikembalikan' WHERE id = ?")->execute([$id]);
            $pdo->commit();
        } catch (Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    /** Hanya pengajuan ditolak/pending atau yang sudah dikembalikan yang boleh dihapus. */
    public static function delete(int $id): void
    {
        $pdo = db();
        $pdo->beginTransaction();
        try {
            $st = $pdo->prepare('SELECT status FROM loans WHERE id = ? FOR UPDATE');
            $st->execute([$id]);
            $status = $st->fetchColumn();
            if ($status === 'dipinjam') {
                throw new RuntimeException('Peminjaman yang masih berjalan harus dikembalikan dulu.');
            }
            $pdo->prepare('DELETE FROM loan_details WHERE loan_id = ?')->execute([$id]);
            $pdo->prepare('DELETE FROM loans WHERE id = ?')->execute([$id]);
            $pdo->commit();
        } catch (Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }
}
