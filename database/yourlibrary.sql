-- YourLibrary: database SEMENTARA untuk mencoba aplikasi.
-- Ganti dengan skema final dari anggota tim database.
-- Peringatan: skrip ini menghapus database "yourlibrary" lalu membuatnya ulang.
--
-- Akun contoh:
--   Admin   : admin@yourlibrary.test  / admin123
--   Anggota : member@yourlibrary.test / member123

DROP DATABASE IF EXISTS yourlibrary;
CREATE DATABASE yourlibrary CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE yourlibrary;

CREATE TABLE users (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    nama       VARCHAR(100) NOT NULL,
    email      VARCHAR(100) NOT NULL UNIQUE,
    password   VARCHAR(255) NOT NULL,
    role       VARCHAR(20)  NOT NULL DEFAULT 'member',
    created_at TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE categories (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    category_name VARCHAR(100) NOT NULL,
    description   LONGTEXT NULL
) ENGINE=InnoDB;

CREATE TABLE books (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    title       VARCHAR(100) NOT NULL,
    author      VARCHAR(100) NOT NULL,
    publisher   VARCHAR(100) NOT NULL,
    year        DATE NOT NULL,
    stock       INT NOT NULL DEFAULT 0,
    description LONGTEXT NULL,
    category_id INT NOT NULL,
    FOREIGN KEY (category_id) REFERENCES categories(id)
) ENGINE=InnoDB;

CREATE TABLE loans (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    loan_date  DATE NOT NULL,
    due_date   DATE NOT NULL,
    status     VARCHAR(20) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    user_id    INT NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id)
) ENGINE=InnoDB;

CREATE TABLE loan_details (
    book_id           INT NOT NULL,
    loan_id           INT NOT NULL,
    quantity          INT NOT NULL,
    returned_quantity INT NOT NULL DEFAULT 0,
    PRIMARY KEY (book_id, loan_id),
    FOREIGN KEY (book_id) REFERENCES books(id),
    FOREIGN KEY (loan_id) REFERENCES loans(id)
) ENGINE=InnoDB;

INSERT INTO users (nama, email, password, role) VALUES
('Admin YourLibrary', 'admin@yourlibrary.test',  '$2y$10$sh3ciCC81BmoTqNr7fFvjuGp56uemYMEO28ZJegpGhs9nhA1tfDSC', 'admin'),
('Budi Santoso',      'member@yourlibrary.test', '$2y$10$7Tw3p.klwiatGd5L50bHgOmMlycw1QbrJVcX0EhU0yiAFPYjemiLS', 'member');

INSERT INTO categories (category_name, description) VALUES
('Fiksi',      'Cerita rekaan dan imajinasi'),
('Teknologi',  'Pemrograman, komputer, dan sains terapan'),
('Pendidikan', 'Buku pelajaran dan pengembangan diri'),
('Sejarah',    'Peristiwa dan tokoh masa lalu'),
('Novel',      'Novel populer dan sastra');

INSERT INTO books (title, author, publisher, year, stock, description, category_id) VALUES
('Laskar Pelangi',      'Andrea Hirata',     'Bentang Pustaka', '2005-01-01', 6, 'Sepuluh anak di Belitung berjuang mempertahankan sekolah mereka.', 5),
('Filosofi Teras',      'Henry Manampiring', 'Kompas',          '2018-01-01', 0, 'Pengantar filsafat Stoa untuk kehidupan sehari-hari.', 3),
('Bumi',                'Tere Liye',         'Gramedia',        '2014-01-01', 4, 'Petualangan seorang remaja dengan dunia paralel.', 1),
('Laut Bercerita',      'Leila S. Chudori',  'KPG',             '2017-01-01', 3, 'Kisah persahabatan dan kehilangan di masa Orde Baru.', 4),
('Dunia di Balik Kode', 'Ardi Pratama',      'Informatika',     '2021-01-01', 5, 'Pengantar logika pemrograman untuk pemula.', 2),
('Hujan',               'Tere Liye',         'Gramedia',        '2016-01-01', 2, 'Kisah tentang persahabatan, kenangan, dan masa depan.', 1),
('Pulang',              'Leila S. Chudori',  'KPG',             '2012-01-01', 3, 'Perjalanan eksil politik dan pencarian rumah.', 5),
('Jejak Fajar',         'Mira Sasmita',      'Pustaka Media',   '2019-01-01', 4, 'Menelusuri sejarah lokal lewat catatan perjalanan.', 4);