<?php
declare(strict_types=1);

class Category
{
    public static function all(): array
    {
        return db()->query('SELECT * FROM categories ORDER BY category_name')->fetchAll();
    }

    public static function withCounts(): array
    {
        return db()->query(
            'SELECT c.*, COUNT(b.id) AS total_books
             FROM categories c LEFT JOIN books b ON b.category_id = c.id
             GROUP BY c.id, c.category_name, c.description
             ORDER BY c.category_name'
        )->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $st = db()->prepare('SELECT * FROM categories WHERE id = ?');
        $st->execute([$id]);
        return $st->fetch() ?: null;
    }

    public static function create(string $name, string $desc): void
    {
        db()->prepare('INSERT INTO categories (category_name, description) VALUES (?, ?)')->execute([$name, $desc]);
    }

    public static function update(int $id, string $name, string $desc): void
    {
        db()->prepare('UPDATE categories SET category_name = ?, description = ? WHERE id = ?')->execute([$name, $desc, $id]);
    }

    /** Mengembalikan false jika kategori masih dipakai buku. */
    public static function delete(int $id): bool
    {
        try {
            return db()->prepare('DELETE FROM categories WHERE id = ?')->execute([$id]);
        } catch (PDOException $e) {
            return false;
        }
    }

    public static function count(): int
    {
        return (int) db()->query('SELECT COUNT(*) FROM categories')->fetchColumn();
    }
}
