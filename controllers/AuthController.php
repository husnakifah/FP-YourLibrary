<?php
declare(strict_types=1);

class AuthController
{
    private static function art(string $variant, string $badge, string $title, string $text): array
    {
        return ['artClass' => $variant, 'artBadge' => $badge, 'artTitle' => $title, 'artText' => $text];
    }

    public static function login(): void
    {
        $old = [];
        $error = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $old = $_POST;
            $email = trim((string) ($_POST['email'] ?? ''));
            $password = (string) ($_POST['password'] ?? '');
            $as = (string) ($_POST['as'] ?? 'member');
            $user = $email !== '' ? User::findByEmail($email) : null;

            if (!$user || !password_verify($password, $user['password'])) {
                $error = 'Email atau password tidak cocok.';
            } elseif ($as === 'admin' && $user['role'] !== 'admin') {
                $error = 'Akun ini bukan akun admin.';
            } else {
                session_regenerate_id(true);
                $_SESSION['user'] = [
                    'id' => (int) $user['id'], 'nama' => $user['nama'],
                    'email' => $user['email'], 'role' => $user['role'],
                ];
                flash('success', 'Selamat datang, ' . $user['nama'] . '.');
                redirect(dashboard_route());
            }
        }

        view('auth/login', ['title' => 'Masuk', 'old' => $old, 'error' => $error]
            + self::art('art-a', 'Ruang baca digital', 'Buka buku. Buka dunia.', 'Pinjam buku, temukan penulis baru, dan lanjutkan bacaanmu dari mana saja.'), 'auth');
    }

    public static function register(): void
    {
        $errors = [];
        $old = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $old = $_POST;
            $nama = trim((string) ($_POST['nama'] ?? ''));
            $email = trim((string) ($_POST['email'] ?? ''));
            $pass = (string) ($_POST['password'] ?? '');
            $confirm = (string) ($_POST['confirm'] ?? '');

            if (mb_strlen($nama) < 3 || mb_strlen($nama) > 100) {
                $errors['nama'] = 'Nama harus 3–100 karakter.';
            }
            if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 100) {
                $errors['email'] = 'Format email tidak valid.';
            } elseif (User::emailExists($email)) {
                $errors['email'] = 'Email sudah terdaftar. Silakan masuk.';
            }
            if (strlen($pass) < 8) {
                $errors['password'] = 'Password minimal 8 karakter.';
            }
            if ($pass !== $confirm) {
                $errors['confirm'] = 'Konfirmasi password tidak sama.';
            }

            if (!$errors) {
                User::create($nama, $email, $pass, 'member');
                flash('success', 'Akun berhasil dibuat. Silakan masuk.');
                redirect('login');
            }
        }

        view('auth/register', ['title' => 'Daftar', 'old' => $old, 'errors' => $errors]
            + self::art('art-b', 'Mulai membaca', 'Cerita baru menantimu.', 'Satu akun untuk menemukan, meminjam, dan menikmati buku favoritmu.'), 'auth');
    }

    public static function logout(): void
    {
        $_SESSION = [];
        session_regenerate_id(true);
        flash('success', 'Kamu sudah keluar.');
        redirect('home');
    }
}
