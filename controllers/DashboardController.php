<?php
declare(strict_types=1);

class DashboardController
{
    public static function admin(): void
    {
        view('admin/dashboard', [
            'title'   => 'Dashboard', 'active' => 'dashboard',
            'books'   => Book::count(), 'cats' => Category::count(), 'members' => User::countMembers(),
            'stats'   => Loan::stats(), 'recent' => Loan::recent(6),
        ], 'admin');
    }

    public static function member(): void
    {
        $uid = (int) auth_user()['id'];
        $loans = Loan::byUser($uid);
        $count = fn(string $s) => count(array_filter($loans, fn($l) => $l['status'] === $s));
        [$latest] = Book::search(['avail' => 'ready'], 1, 4);
        view('member/dashboard', [
            'title' => 'Dashboard', 'active' => 'dashboard',
            'running' => array_values(array_filter($loans, fn($l) => in_array($l['status'], ['pending', 'dipinjam'], true))),
            'nPending' => $count('pending'), 'nBorrowed' => $count('dipinjam'), 'nDone' => $count('dikembalikan'),
            'latest' => $latest,
        ]);
    }
}
