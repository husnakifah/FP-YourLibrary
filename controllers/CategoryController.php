<?php
declare(strict_types=1);

class CategoryController
{
    public static function index(): void
    {
        view('admin/categories/index', ['title' => 'Kategori', 'active' => 'categories', 'cats' => Category::withCounts()], 'admin');
    }

    public static function create(): void
    {
        self::form('Tambah Kategori', [], [], url('admin/categories/store'));
    }

    public static function edit(): void
    {
        $cat = Category::find((int) ($_GET['id'] ?? 0));
        if (!$cat) {
            flash('warning', 'Kategori tidak ditemukan.');
            redirect('admin/categories');
        }
        self::form('Ubah Kategori', $cat, [], url('admin/categories/update', ['id' => $cat['id']]));
    }

    private static function form(string $title, array $old, array $errors, string $action): void
    {
        view('admin/categories/form', ['title' => $title, 'active' => 'categories', 'old' => $old, 'errors' => $errors, 'action' => $action], 'admin');
    }

    private static function validate(array $in): array
    {
        $name = trim((string) ($in['category_name'] ?? ''));
        $desc = trim((string) ($in['description'] ?? ''));
        $e = [];
        if ($name === '' || mb_strlen($name) > 100) {
            $e['category_name'] = 'Nama kategori wajib diisi (maksimal 100 karakter).';
        }
        return [$e, $name, $desc];
    }

    public static function store(): void
    {
        [$errors, $name, $desc] = self::validate($_POST);
        if ($errors) {
            self::form('Tambah Kategori', $_POST, $errors, url('admin/categories/store'));
            return;
        }
        Category::create($name, $desc);
        flash('success', 'Kategori ditambahkan.');
        redirect('admin/categories');
    }

    public static function update(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        if (!Category::find($id)) {
            redirect('admin/categories');
        }
        [$errors, $name, $desc] = self::validate($_POST);
        if ($errors) {
            self::form('Ubah Kategori', $_POST, $errors, url('admin/categories/update', ['id' => $id]));
            return;
        }
        Category::update($id, $name, $desc);
        flash('success', 'Kategori diperbarui.');
        redirect('admin/categories');
    }

    public static function delete(): void
    {
        if (Category::delete((int) ($_POST['id'] ?? 0))) {
            flash('success', 'Kategori dihapus.');
        } else {
            flash('danger', 'Kategori masih dipakai oleh buku, pindahkan bukunya dulu.');
        }
        redirect('admin/categories');
    }
}
