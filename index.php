<?php
declare(strict_types=1);

require __DIR__ . '/config/database.php';
require __DIR__ . '/config/helpers.php';
foreach (['User', 'Book', 'Category', 'Loan'] as $m) {
    require __DIR__ . "/models/$m.php";
}
foreach (['Auth', 'Book', 'Category', 'Member', 'Loan', 'Dashboard'] as $c) {
    require __DIR__ . "/controllers/{$c}Controller.php";
}

/* Peta rute: 'rute' => [Controller, method, akses]
   Akses: public | guest | auth | member | admin */
$routes = [
    'home'     => ['BookController', 'home', 'public'],
    'catalog'  => ['BookController', 'catalog', 'public'],
    'detail'   => ['BookController', 'detail', 'public'],
    'about'    => ['BookController', 'about', 'public'],
    'login'    => ['AuthController', 'login', 'guest'],
    'register' => ['AuthController', 'register', 'guest'],
    'logout'   => ['AuthController', 'logout', 'auth'],

    'member/dashboard' => ['DashboardController', 'member', 'member'],
    'member/history'   => ['LoanController', 'history', 'member'],
    'loans/request'    => ['LoanController', 'request', 'member'],

    'admin/dashboard'     => ['DashboardController', 'admin', 'admin'],
    'admin/loans'         => ['LoanController', 'index', 'admin'],
    'admin/loans/create'  => ['LoanController', 'create', 'admin'],
    'admin/loans/store'   => ['LoanController', 'store', 'admin'],
    'admin/loans/approve' => ['LoanController', 'approve', 'admin'],
    'admin/loans/reject'  => ['LoanController', 'reject', 'admin'],
    'admin/loans/return'  => ['LoanController', 'returnBook', 'admin'],
    'admin/loans/delete'  => ['LoanController', 'delete', 'admin'],
    'admin/returns'       => ['LoanController', 'returns', 'admin'],
];

// Rute CRUD admin: index, create, store, edit, update, delete
foreach (['books' => 'BookController', 'categories' => 'CategoryController', 'members' => 'MemberController'] as $prefix => $ctrl) {
    foreach (['index', 'create', 'store', 'edit', 'update', 'delete'] as $action) {
        $routes["admin/$prefix" . ($action === 'index' ? '' : "/$action")] = [$ctrl, $action, 'admin'];
    }
}

$route = (string) ($_GET['r'] ?? 'home');
if (!isset($routes[$route])) {
    http_response_code(404);
    view('public/error', ['title' => 'Halaman tidak ditemukan', 'code' => 404, 'message' => 'Halaman yang kamu cari tidak ada.']);
    exit;
}

[$class, $method, $access] = $routes[$route];
$user = auth_user();

if ($access === 'guest' && $user) {
    redirect(dashboard_route());
}
if (in_array($access, ['auth', 'member', 'admin'], true) && !$user) {
    flash('warning', 'Masuk dulu untuk melanjutkan.');
    redirect('login');
}
if ($access === 'admin' && !is_admin()) {
    http_response_code(403);
    view('public/error', ['title' => 'Akses ditolak', 'code' => 403, 'message' => 'Halaman ini hanya untuk admin.']);
    exit;
}
if ($access === 'member' && is_admin()) {
    redirect('admin/dashboard');
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !csrf_valid()) {
    http_response_code(419);
    view('public/error', ['title' => 'Sesi kedaluwarsa', 'code' => 419, 'message' => 'Token formulir tidak valid. Muat ulang halaman lalu coba lagi.']);
    exit;
}

$class::$method();
