<?php
declare(strict_types=1);

class User
{
    public static function findByEmail(string $email): ?array
    {
        $st = db()->prepare('SELECT * FROM users WHERE email = ?');
        $st->execute([$email]);
        return $st->fetch() ?: null;
    }

    public static function find(int $id): ?array
    {
        $st = db()->prepare('SELECT * FROM users WHERE id = ?');
        $st->execute([$id]);
        return $st->fetch() ?: null;
    }

    public static function emailExists(string $email, int $exceptId = 0): bool
    {
        $st = db()->prepare('SELECT COUNT(*) FROM users WHERE email = ? AND id <> ?');
        $st->execute([$email, $exceptId]);
        return (bool) $st->fetchColumn();
    }

    public static function create(string $nama, string $email, string $password, string $role = 'member'): void
    {
        db()->prepare('INSERT INTO users (nama, email, password, role) VALUES (?, ?, ?, ?)')
            ->execute([$nama, $email, password_hash($password, PASSWORD_DEFAULT), $role]);
    }

    public static function members(string $q, int $page, int $per): array
    {
        $p = ['role' => 'member'];
        $where = "WHERE role = :role";
        if ($q !== '') {
            $where .= ' AND (nama LIKE :q1 OR email LIKE :q2)';
            $p['q1'] = $p['q2'] = '%' . $q . '%';
        }
        $st = db()->prepare("SELECT COUNT(*) FROM users $where");
        $st->execute($p);
        $total = (int) $st->fetchColumn();

        $off = max(0, ($page - 1) * $per);
        $st = db()->prepare("SELECT * FROM users $where ORDER BY id DESC LIMIT $per OFFSET $off");
        $st->execute($p);
        return [$st->fetchAll(), $total];
    }

    public static function allMembers(): array
    {
        return db()->query("SELECT id, nama, email FROM users WHERE role = 'member' ORDER BY nama")->fetchAll();
    }

    public static function updateMember(int $id, string $nama, string $email, ?string $password): void
    {
        if ($password !== null && $password !== '') {
            db()->prepare("UPDATE users SET nama = ?, email = ?, password = ? WHERE id = ? AND role = 'member'")
                ->execute([$nama, $email, password_hash($password, PASSWORD_DEFAULT), $id]);
        } else {
            db()->prepare("UPDATE users SET nama = ?, email = ? WHERE id = ? AND role = 'member'")
                ->execute([$nama, $email, $id]);
        }
    }

    /** Mengembalikan false jika anggota masih punya riwayat peminjaman. */
    public static function deleteMember(int $id): bool
    {
        try {
            return db()->prepare("DELETE FROM users WHERE id = ? AND role = 'member'")->execute([$id]);
        } catch (PDOException $e) {
            return false;
        }
    }

    public static function countMembers(): int
    {
        return (int) db()->query("SELECT COUNT(*) FROM users WHERE role = 'member'")->fetchColumn();
    }
}
