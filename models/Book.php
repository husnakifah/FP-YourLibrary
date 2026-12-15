<?php
declare(strict_types=1);

class Book
{
    /** Filter: q, category, avail (ready|out). Mengembalikan [baris, total]. */
    public static function search(array $f, int $page = 1, int $per = PER_PAGE): array
    {
        $w = [];
        $p = [];
        if (($f['q'] ?? '') !== '') {
            $w[] = '(b.title LIKE :q1 OR b.author LIKE :q2)';
            $p['q1'] = $p['q2'] = '%' . $f['q'] . '%';
        }
        if (!empty($f['category'])) {
            $w[] = 'b.category_id = :cat';
            $p['cat'] = (int) $f['category'];
        }
        if (($f['avail'] ?? '') === 'ready') {
            $w[] = 'b.stock > 0';
        } elseif (($f['avail'] ?? '') === 'out') {
            $w[] = 'b.stock <= 0';
        }
        $where = $w ? 'WHERE ' . implode(' AND ', $w) : '';

        $st = db()->prepare("SELECT COUNT(*) FROM books b $where");
        $st->execute($p);
        $total = (int) $st->fetchColumn();

        $off = max(0, ($page - 1) * $per);
        $st = db()->prepare(
            "SELECT b.*, c.category_name FROM books b
             LEFT JOIN categories c ON c.id = b.category_id
             $where ORDER BY b.id DESC LIMIT $per OFFSET $off"
        );
        $st->execute($p);
        return [$st->fetchAll(), $total];
    }

    public static function find(int $id): ?array
    {
        $st = db()->prepare(
            'SELECT b.*, c.category_name FROM books b
             LEFT JOIN categories c ON c.id = b.category_id WHERE b.id = ?'
        );
        $st->execute([$id]);
        return $st->fetch() ?: null;
    }

    public static function related(?int $categoryId, int $exceptId, int $limit = 3): array
    {
        $st = db()->prepare(
            "SELECT b.*, c.category_name FROM books b
             LEFT JOIN categories c ON c.id = b.category_id
             WHERE b.id <> :id ORDER BY (b.category_id <=> :cat) DESC, b.id DESC LIMIT $limit"
        );
        $st->execute(['id' => $exceptId, 'cat' => $categoryId]);
        return $st->fetchAll();
    }

    public static function create(array $d): void
    {
        db()->prepare(
            'INSERT INTO books (title, author, publisher, year, stock, description, category_id)
             VALUES (:title, :author, :publisher, :year, :stock, :description, :category_id)'
        )->execute($d);
    }

    public static function update(int $id, array $d): void
    {
        $d['id'] = $id;
        db()->prepare(
            'UPDATE books SET title = :title, author = :author, publisher = :publisher, year = :year,
             stock = :stock, description = :description, category_id = :category_id WHERE id = :id'
        )->execute($d);
    }

    /** Mengembalikan false jika buku masih punya riwayat peminjaman. */
    public static function delete(int $id): bool
    {
        try {
            return db()->prepare('DELETE FROM books WHERE id = ?')->execute([$id]);
        } catch (PDOException $e) {
            return false;
        }
    }

    public static function count(): int
    {
        return (int) db()->query('SELECT COUNT(*) FROM books')->fetchColumn();
    }
}
