-- ============================================================
--  SATE SABAR MENANTI — Setup Database MySQL
--  Jalankan file ini di phpMyAdmin atau MySQL terminal
--  Urutan: 1) Buat database -> 2) USE -> 3) Buat tabel -> 4) Insert data
-- ============================================================

CREATE DATABASE IF NOT EXISTS sate_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE sate_db;

-- ─── 1. TABEL admin_web ──────────────────────────────────────
CREATE TABLE IF NOT EXISTS admin_web (
    id_user      INT          NOT NULL AUTO_INCREMENT,
    username     VARCHAR(50)  NOT NULL UNIQUE,
    password     VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL,
    PRIMARY KEY (id_user)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ─── 2. TABEL menus ──────────────────────────────────────────
CREATE TABLE IF NOT EXISTS menus (
    id_menu             INT            NOT NULL AUTO_INCREMENT,
    id_user             INT            NOT NULL,
    nama_sate           VARCHAR(100)   NOT NULL,
    kategori            VARCHAR(20)    NOT NULL DEFAULT 'sate',
    deskripsi_menu      TEXT,
    gambar_menu         VARCHAR(255),
    harga               DECIMAL(10,2)  NOT NULL,
    status_ketersediaan VARCHAR(20)    NOT NULL DEFAULT 'tersedia',
    badge               VARCHAR(50)    DEFAULT '',
    PRIMARY KEY (id_menu),
    CONSTRAINT chk_kategori CHECK (kategori IN ('sate','lontong','minuman')),
    CONSTRAINT chk_status    CHECK (status_ketersediaan IN ('tersedia','tidak tersedia')),
    FOREIGN KEY (id_user) REFERENCES admin_web(id_user) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ─── 3. TABEL galleries ──────────────────────────────────────
CREATE TABLE IF NOT EXISTS galleries (
    id_gallery  INT          NOT NULL AUTO_INCREMENT,
    id_user     INT          NOT NULL,
    file_gambar VARCHAR(255) NOT NULL,
    keterangan  TEXT,
    PRIMARY KEY (id_gallery),
    FOREIGN KEY (id_user) REFERENCES admin_web(id_user) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ─── 4. TABEL outlets ────────────────────────────────────────
CREATE TABLE IF NOT EXISTS outlets (
    id_outlet       INT          NOT NULL AUTO_INCREMENT,
    id_user         INT          NOT NULL,
    nama_cabang     VARCHAR(100) NOT NULL,
    alamat_lengkap  TEXT         NOT NULL,
    jam_operasional VARCHAR(100),
    nomor_telepon   VARCHAR(20),
    PRIMARY KEY (id_outlet),
    FOREIGN KEY (id_user) REFERENCES admin_web(id_user) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ─── 5. TABEL ulasan ─────────────────────────────────────────
CREATE TABLE IF NOT EXISTS ulasan (
    id_ulasan      INT          NOT NULL AUTO_INCREMENT,
    id_menu        INT          NOT NULL,
    nama_pelanggan VARCHAR(100) NOT NULL,
    rating         TINYINT      NOT NULL,
    ulasan_teks    TEXT,
    tanggal_ulasan DATE         NOT NULL,
    PRIMARY KEY (id_ulasan),
    CONSTRAINT chk_rating CHECK (rating BETWEEN 1 AND 5),
    FOREIGN KEY (id_menu) REFERENCES menus(id_menu) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ─── DATA AWAL: admin ─────────────────────────────────────────
-- Password: admin123 (ganti setelah login pertama!)
INSERT INTO admin_web (username, password, nama_lengkap) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator Utama');

-- ─── DATA AWAL: menus ─────────────────────────────────────────
INSERT INTO menus (id_user, nama_sate, kategori, deskripsi_menu, harga, status_ketersediaan, badge) VALUES
(1,'Sate Ayam',        'sate',    'Daging ayam kampung pilihan, dimarinasi bumbu rempah, bumbu kacang khas.',      25000,'tersedia',      'Terlaris'),
(1,'Sate Kambing',     'sate',    'Kambing muda empuk, bumbu kecap manis dengan irisan bawang merah segar.',       32000,'tersedia',      'Premium'),
(1,'Sate Sapi',        'sate',    'Daging sapi has dalam, dipanggang sempurna dengan bumbu kacang legit.',         30000,'tersedia',      ''),
(1,'Sate Padang',      'sate',    'Sate dengan kuah kari kuning khas Padang, pedas gurih menggugah selera.',      28000,'tersedia',      'Pedas'),
(1,'Sate Lilit',       'sate',    'Daging cincang berbumbu dibungkus di tusukan sereh, gaya Bali-Melayu.',         27000,'tersedia',      'Spesial'),
(1,'Lontong Sate',     'lontong', 'Lontong kenyal dengan 5 tusuk sate + siraman bumbu kacang + kuah.',            30000,'tersedia',      ''),
(1,'Nasi Sate Komplit','lontong', 'Nasi putih pulen + 8 tusuk sate pilihan + bumbu kacang + acar.',               35000,'tersedia',      'Rekomendasi'),
(1,'Es Teh Manis',     'minuman', 'Teh hitam brewed, disajikan dingin menyegarkan.',                               8000,'tersedia',      ''),
(1,'Es Jeruk Peras',   'minuman', 'Jeruk segar diperas langsung, tanpa pengawet.',                                10000,'tersedia',      'Segar');

-- ─── DATA AWAL: outlets ───────────────────────────────────────
INSERT INTO outlets (id_user, nama_cabang, alamat_lengkap, jam_operasional, nomor_telepon) VALUES
(1,'Cabang Sei Beduk',   'Jl. Sei Beduk Raya No. 47, Tanjung Uncang, Batam 29432',   'Senin–Minggu 10:00–22:00','0811-7788-990'),
(1,'Cabang Batam Centre','Jl. Ahmad Yani No. 12, Batam Centre, Batam 29456',         'Senin–Minggu 09:00–22:00','0811-7788-991');

-- ─── DATA AWAL: ulasan ────────────────────────────────────────
INSERT INTO ulasan (id_menu, nama_pelanggan, rating, ulasan_teks, tanggal_ulasan) VALUES
(1,'Ahmad R.',5,'Sudah langganan bertahun-tahun! Bumbu kacangnya beda dari tempat lain, legit dan wangi.','2026-05-10'),
(7,'Sari W.', 5,'Favorit keluarga! Setiap minggu pasti ke sini. Dagingnya empuk banget.',               '2026-05-08'),
(4,'Budi S.', 4,'Sate padangnya autentik, kuahnya kental dan harum. Recommended untuk yang suka pedas!','2026-05-05');
