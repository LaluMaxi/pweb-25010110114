# Tugas 4 Pemrograman Web: Toko Produk

- Nama  : Lalu Maximilian Fiqri
- NIM   : 25010110114
- Kelas : KELAS B
- Toko  : Toko Pakaian "MAX FASHION"

## Cara Menjalankan

1. Clone repo ini ke folder `htdocs` XAMPP, dengan nama folder `pweb-25010110114`.
2. Nyalakan Apache dan MySQL.
3. Buat database `pweb_tugas`, lalu impor `database/pweb_tugas.sql`.
4. Buka http://localhost/pweb-25010110114/
5. Login: `admin@pweb.test` / `admin123`

## Struktur Tabel

### kategori

| Kolom | Tipe |
|---|---|
| kategori_id | INT, AUTO_INCREMENT, PRIMARY KEY |
| kategori_name | VARCHAR(50), NOT NULL, UNIQUE |
| kategori_keterangan | VARCHAR(255), NULL |
| created_at | TIMESTAMP |

### produk

| Kolom | Tipe |
|---|---|
| produk_id | INT, AUTO_INCREMENT, PRIMARY KEY |
| kategori_id | INT, NOT NULL, FOREIGN KEY |
| produk_kode | VARCHAR(10), NOT NULL, UNIQUE |
| produk_name | VARCHAR(100), NOT NULL |
| produk_harga | INT UNSIGNED, NOT NULL |
| produk_stok | INT UNSIGNED, DEFAULT 0 |
| produk_kondisi | ENUM('baru','bekas'), DEFAULT 'baru' |
| produk_deskripsi | TEXT, NULL |
| produk_gambar | VARCHAR(100), NULL |
| produk_status | TINYINT(1), DEFAULT 1 |
| created_at | TIMESTAMP |

### Relasi

Satu kategori punya banyak produk (kategori 1 : N produk). Kolom `produk.kategori_id` merujuk ke `kategori.kategori_id`. Kategori yang masih punya produk tidak bisa dihapus.

## Tangkapan Layar

### Login
![Login](docs/1-login.png)

### Daftar Kategori
![Daftar kategori](docs/2-kategori.png)

### Daftar Produk
![Daftar produk](docs/3-produk.png)

### Form Produk
![Form produk](docs/4-form-produk.png)

### Detail Produk
![Detail produk](docs/5-detail.png)

### Konfirmasi Hapus
![Konfirmasi hapus](docs/6-hapus.png)

## Tabel Uji Fungsi

| No | Skenario | Langkah | Hasil yang diharapkan | Hasil |
|----|----------|---------|-----------------------|-------|
| 1 | Login, password salah | Isi password salah, klik Masuk | Muncul "Email atau password salah." | Belum diuji |
| 2 | Login benar | Login dengan akun admin | Masuk ke daftar kategori | Belum diuji |
| 3 | Akses tanpa login | Logout, buka /produk | Diarahkan ke halaman login | Belum diuji |
| 4 | Nama kategori kembar | Tambah kategori "Kaos" | Ditolak, sudah terdaftar | Belum diuji |
| 5 | Hapus kategori berisi produk | Hapus kategori "Kaos" | Ditolak, kategori masih dipakai | Belum diuji |
| 6 | Buka URL hapus langsung | Buka /kategori/delete/1 | Halaman 404 | Belum diuji |
| 7 | Kode produk kembar | Tambah produk berkode KS001 | Ditolak, sudah terdaftar | Belum diuji |
| 8 | Kode produk bersimbol | Isi kode AB-1 | Hanya boleh huruf dan angka | Belum diuji |
| 9 | Upload file PDF | Pilih file PDF sebagai gambar | Gambar ditolak | Belum diuji |
| 10 | Ubah tanpa ganti gambar | Ubah stok, klik Simpan | Gambar lama tetap | Belum diuji |
| 11 | Ganti gambar | Pilih gambar baru, Simpan | File lama terhapus dari folder | Belum diuji |
| 12 | Hapus produk | Hapus produk bergambar | Data dan file gambar terhapus | Belum diuji |
