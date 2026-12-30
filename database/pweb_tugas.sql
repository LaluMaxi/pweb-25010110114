CREATE TABLE users (
    user_id       INT AUTO_INCREMENT PRIMARY KEY,
    user_name     VARCHAR(100) NOT NULL,
    user_email    VARCHAR(100) NOT NULL UNIQUE,
    user_password VARCHAR(255) NOT NULL,
    created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE kategori (
    kategori_id         INT AUTO_INCREMENT PRIMARY KEY,
    kategori_name       VARCHAR(50) NOT NULL UNIQUE,
    kategori_keterangan VARCHAR(255) NULL,
    created_at          TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE produk (
    produk_id        INT AUTO_INCREMENT PRIMARY KEY,
    kategori_id      INT NOT NULL,
    produk_kode      VARCHAR(10) NOT NULL UNIQUE,
    produk_name      VARCHAR(100) NOT NULL,
    produk_harga     INT UNSIGNED NOT NULL,
    produk_stok      INT UNSIGNED NOT NULL DEFAULT 0,
    produk_kondisi   ENUM('baru','bekas') NOT NULL DEFAULT 'baru',
    produk_deskripsi TEXT NULL,
    produk_gambar    VARCHAR(100) NULL,
    produk_status    TINYINT(1) NOT NULL DEFAULT 1,
    created_at       TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (kategori_id) REFERENCES kategori (kategori_id)
);

-- Akun admin. Password: admin123 (hasil password_hash)
INSERT INTO users (user_name, user_email, user_password) VALUES
('LALU MAXIMILIAN FIQRI', 'admin@pweb.test', '$2y$10$SbIN.RlFyZhLVRLiX9Ql6.VVZb4npzcUPfyVt6FgXub6PMSfYyD2.');

-- Kategori MAX FASHION
INSERT INTO kategori (kategori_name, kategori_keterangan) VALUES
('Kaos', 'Kaos pria dan wanita dari berbagai bahan dan model.'),
('Celana', 'Celana panjang, celana pendek, dan jeans untuk sehari-hari.'),
('Jaket', 'Jaket, hoodie, dan outer untuk cuaca dingin maupun gaya santai.'),
('Aksesori', 'Topi, ikat pinggang, tas kecil, dan pelengkap penampilan lainnya.');