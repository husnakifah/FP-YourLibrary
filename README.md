# YourLibrary

Aplikasi web pengelolaan perpustakaan digital (HTML, CSS, Bootstrap 5, JavaScript, PHP Native/PDO, MySQL).
Pola: MVC sederhana dengan satu pintu masuk (`index.php`) dan rute `index.php?r=nama/rute`.

## Menjalankan (XAMPP)

1. Salin folder `FP-YourLibrary/` ke `C:\xampp\htdocs\`.
2. Nyalakan **Apache** dan **MySQL** di XAMPP.
3. Cek `config/database.php` (default: host `localhost`, user `root`, password kosong).
4. Buka `http://localhost/yourlibrary/`.

Akses internet dibutuhkan untuk memuat Bootstrap dan font dari CDN. Tanpa internet, tampilan jatuh ke font bawaan dan Bootstrap tidak termuat.

## Alur peminjaman

1. Anggota membuka detail buku lalu menekan **Ajukan Peminjaman** → status `pending` (stok belum berubah).
2. Admin membuka **Peminjaman** lalu **Setujui** → status `dipinjam`, stok berkurang, jatuh tempo `LOAN_DAYS` (7) hari dari hari itu. Admin juga bisa **Tolak** (→ `ditolak`).
3. Admin menekan **Terima pengembalian** (menu Pengembalian) → status `dikembalikan`, stok bertambah.
4. Admin dapat mencatat peminjaman langsung lewat **Catat peminjaman** (langsung `dipinjam`).

Semua perubahan stok memakai transaksi database dan `SELECT ... FOR UPDATE`, sehingga stok tidak bisa minus atau terhitung dua kali.

## Fitur

| Peran | Fitur |
| --- | --- |
| Publik | Beranda, katalog (cari, filter kategori, filter ketersediaan, paginasi), detail buku, tentang |
| Anggota | Register, login, dashboard, katalog, ajukan pinjam, riwayat, logout |
| Admin | Login, dashboard, CRUD buku, CRUD kategori, CRUD anggota, peminjaman (setujui/tolak/catat/hapus), pengembalian, logout |

## Struktur

```
yourlibrary/
├── index.php            front controller + peta rute + penjaga akses
├── config/              database.php (PDO), helpers.php (session, CSRF, view, komponen UI)
├── controllers/         Auth, Book, Category, Member, Loan, Dashboard
├── models/              User, Book, Category, Loan (termasuk loan_details)
├── views/               layouts, auth, admin, member, public
├── assets/              css/style.css, js/app.js
└── database/            yourlibrary.sql (stub)
```

Tambahan di luar rancangan awal: `config/helpers.php`, `DashboardController.php`, dan `views/public/` (halaman publik sesuai desain UI).

## Keamanan (poin rubrik)

- `password_hash()` / `password_verify()`, `session_regenerate_id()` saat login.
- Prepared statements PDO di semua query (emulasi dimatikan).
- Token CSRF di semua form POST. Logout, hapus, dan perubahan status memakai POST.
- Semua output lewat `e()` (`htmlspecialchars`) untuk mencegah XSS.
- Validasi di sisi klien (`assets/js/app.js`) **dan** di sisi server.
- Penjaga akses per rute: `public`, `guest`, `auth`, `member`, `admin`.

## Tampilan Antarmuka Pengguna (Dashboard UI)

### Halaman Login
![Halaman Login](ui/Login.png)

### Landing Page
![Landing Page](ui/Landing%20page.png)

### Detail Buku Publik
![Detail Buku Publik](ui/Detail%20Buku%20·%20Publik.png)

