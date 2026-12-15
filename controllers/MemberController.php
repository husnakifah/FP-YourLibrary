<?php
declare(strict_types=1);

class MemberController
{
    public static function index(): void
    {
        $q = trim((string) ($_GET['q'] ?? ''));
        $page = current_page();
        [$members, $total] = User::members($q, $page, ADMIN_PER_PAGE);
        view('admin/members/index', ['title' => 'Data Anggota', 'active' => 'members', 'members' => $members, 'total' => $total, 'q' => $q, 'page' => $page], 'admin');
    }

    public static function create(): void
    {
        self::form('Tambah Anggota', [], [], url('admin/members/store'), false);
    }

    public static function edit(): void
    {
        $m = User::find((int) ($_GET['id'] ?? 0));
        if (!$m || $m['role'] !== 'member') {
            flash('warning', 'Anggota tidak ditemukan.');
            redirect('admin/members');
        }
        self::form('Ubah Anggota', $m, [], url('admin/members/update', ['id' => $m['id']]), true);
    }

    private static function form(string $title, array $old, array $errors, string $action, bool $editing): void
    {
        view('admin/members/form', ['title' => $title, 'active' => 'members', 'old' => $old, 'errors' => $errors, 'action' => $action, 'editing' => $editing], 'admin');
    }

    private static function validate(array $in, int $id, bool $passwordRequired): array
    {
        $e = [];
        $nama = trim((string) ($in['nama'] ?? ''));
        $email = trim((string) ($in['email'] ?? ''));
        $pass = (string) ($in['password'] ?? '');
        if (mb_strlen($nama) < 3 || mb_strlen($nama) > 100) {
            $e['nama'] = 'Nama harus 3–100 karakter.';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 100) {
            $e['email'] = 'Format email tidak valid.';
        } elseif (User::emailExists($email, $id)) {
            $e['email'] = 'Email sudah dipakai anggota lain.';
        }
        if (($passwordRequired || $pass !== '') && strlen($pass) < 8) {
            $e['password'] = 'Password minimal 8 karakter.';
        }
        return [$e, $nama, $email, $pass];
    }

    public static function store(): void
    {
        [$errors, $nama, $email, $pass] = self::validate($_POST, 0, true);
        if ($errors) {
            self::form('Tambah Anggota', $_POST, $errors, url('admin/members/store'), false);
            return;
        }
        User::create($nama, $email, $pass, 'member');
        flash('success', 'Anggota ditambahkan.');
        redirect('admin/members');
    }

    public static function update(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $m = User::find($id);
        if (!$m || $m['role'] !== 'member') {
            redirect('admin/members');
        }
        [$errors, $nama, $email, $pass] = self::validate($_POST, $id, false);
        if ($errors) {
            self::form('Ubah Anggota', $_POST, $errors, url('admin/members/update', ['id' => $id]), true);
            return;
        }
        User::updateMember($id, $nama, $email, $pass);
        flash('success', 'Data anggota diperbarui.');
        redirect('admin/members');
    }

    public static function delete(): void
    {
        if (User::deleteMember((int) ($_POST['id'] ?? 0))) {
            flash('success', 'Anggota dihapus.');
        } else {
            flash('danger', 'Anggota tidak bisa dihapus karena punya riwayat peminjaman.');
        }
        redirect('admin/members');
    }
}
