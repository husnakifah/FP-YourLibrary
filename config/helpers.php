<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
    session_start();
}

const APP_NAME       = 'YourLibrary';
const LOAN_DAYS      = 7;
const PER_PAGE       = 8;
const ADMIN_PER_PAGE = 10;

/* ---------- Output & routing ---------- */
function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function url(string $route = 'home', array $params = []): string
{
    if ($route === 'home' && !$params) {
        return 'index.php';
    }
    return 'index.php?' . http_build_query(['r' => $route] + $params);
}

function redirect(string $route = 'home', array $params = []): void
{
    header('Location: ' . url($route, $params));
    exit;
}

function old(array $src, string $key, $default = ''): string
{
    return e($src[$key] ?? $default);
}

/* ---------- Flash, CSRF, auth ---------- */
function flash(string $type, string $message): void
{
    $_SESSION['flash'][] = [$type, $message];
}

function flashes(): array
{
    $f = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $f;
}

function csrf_token(): string
{
    return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
}

function csrf_field(): string
{
    return '<input type="hidden" name="_token" value="' . csrf_token() . '">';
}

function csrf_valid(): bool
{
    $known = (string) ($_SESSION['csrf'] ?? '');
    return $known !== '' && hash_equals($known, (string) ($_POST['_token'] ?? ''));
}

function auth_user(): ?array
{
    return $_SESSION['user'] ?? null;
}

function is_admin(): bool
{
    return (auth_user()['role'] ?? '') === 'admin';
}

function dashboard_route(): string
{
    return is_admin() ? 'admin/dashboard' : 'member/dashboard';
}

/* ---------- View ---------- */
function view(string $name, array $data = [], string $layout = 'public'): void
{
    extract($data, EXTR_SKIP);
    ob_start();
    require __DIR__ . '/../views/' . $name . '.php';
    $content = ob_get_clean();
    require __DIR__ . '/../views/layouts/' . $layout . '.php';
}

/* ---------- Format & komponen UI ---------- */
function fmt_date(?string $d): string
{
    if (!$d) {
        return '-';
    }
    $m = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    $t = strtotime($d);
    return date('j', $t) . ' ' . $m[(int) date('n', $t) - 1] . ' ' . date('Y', $t);
}

function book_year(?string $d): string
{
    return $d ? date('Y', strtotime($d)) : '-';
}

function cover_palette(int $id): array
{
    $p = [
        ['#2b3560', '#f4d982', '#e9e1ff'],
        ['#e8a07c', '#3a2a28', '#fbe3ea'],
        ['#bccb98', '#27402f', '#ecf0d9'],
        ['#2a6580', '#ffffff', '#dcf3f8'],
        ['#5b49c9', '#ffffff', '#e6e9ff'],
        ['#e1b9e0', '#4a2c55', '#f7e6f4'],
        ['#f2c96a', '#4a3510', '#fdf0d3'],
        ['#8fc9c8', '#1f4a4a', '#dcf3f8'],
    ];
    return $p[$id % count($p)];
}

function book_cover(array $b): string
{
    $c = cover_palette((int) ($b['id'] ?? 0));
    return '<div class="cover" style="--cb:' . $c[0] . ';--cf:' . $c[1] . '">'
        . '<span class="cover-title">' . e($b['title']) . '</span>'
        . '<span class="cover-art"></span>'
        . '<span class="cover-author">' . e($b['author']) . '</span></div>';
}

function cat_class(?int $id): string
{
    return 'c' . (($id ?? 0) % 6);
}

function status_badge(string $status, ?string $due = null): string
{
    $late = $status === 'dipinjam' && $due && $due < date('Y-m-d');
    [$label, $cls] = match (true) {
        $late                      => ['Terlambat', 'danger'],
        $status === 'pending'      => ['Menunggu', 'warning'],
        $status === 'dipinjam'     => ['Dipinjam', 'primary'],
        $status === 'dikembalikan' => ['Dikembalikan', 'success'],
        default                    => ['Ditolak', 'secondary'],
    };
    return '<span class="badge text-bg-' . $cls . '">' . $label . '</span>';
}

function pager(int $total, int $page, int $per, string $route, array $params = []): string
{
    $pages = max(1, (int) ceil($total / $per));
    if ($pages <= 1) {
        return '';
    }
    $html = '<nav class="yl-pager" aria-label="Halaman">';
    for ($i = 1; $i <= $pages; $i++) {
        $html .= '<a class="' . ($i === $page ? 'active' : '') . '" href="' . e(url($route, $params + ['page' => $i])) . '">' . $i . '</a>';
    }
    return $html . '<span>Halaman ' . $page . ' dari ' . $pages . '</span></nav>';
}

function current_page(): int
{
    return max(1, (int) ($_GET['page'] ?? 1));
}
