# Aplikasi Pendaftaran Siswa Baru

Aplikasi pembelajaran PHP dan MySQL dengan fitur tambah, lihat, ubah, dan hapus data (CRUD). Susunan berkas sengaja dibuat ringkas: `config.php` untuk koneksi, `index.php` untuk formulir dan daftar, lalu berkas terpisah untuk menyimpan, memperbarui, dan menghapus data.

## Yang dibutuhkan

- XAMPP (Apache, PHP, dan MySQL/MariaDB) atau lingkungan setara.
- Browser dan editor teks.

## 1. Jalankan layanan lokal

Pasang XAMPP, lalu buka XAMPP Control Panel dan jalankan **Apache** serta **MySQL**. Salin seluruh isi folder aplikasi ini ke folder `htdocs/pendaftaran-siswa` di direktori XAMPP. Contoh lokasi Windows: `C:\xampp\htdocs\pendaftaran-siswa`.

## 2. Buat database dan tabel

1. Buka `http://localhost/phpmyadmin`.
2. Pilih tab **Import**, pilih berkas `database.sql` dari folder aplikasi, lalu tekan **Import/Go**.
3. Database `pendaftaran_siswa` dan tabel `calon_siswa` akan dibuat.

Alternatif: buka tab SQL di phpMyAdmin, salin isi `database.sql`, lalu jalankan.

Kolom tabel menyimpan nama, alamat, jenis kelamin, agama, sekolah asal, serta waktu pendaftaran. `id` dibuat otomatis sebagai kunci utama.

## 3. Hubungkan PHP ke MySQL

Buka `config.php`. Isian awal memakai host `localhost`, pengguna `root`, kata sandi kosong, dan database `pendaftaran_siswa`—umum untuk XAMPP lokal. Jika Anda mengatur kata sandi MySQL, ubah `$password` sesuai kata sandi itu. Jangan membagikan konfigurasi yang berisi kata sandi.

File ini membuka koneksi dengan `new mysqli(...)` dan mengatur karakter `utf8mb4` agar teks Indonesia tersimpan dengan baik. Semua halaman memuat file ini melalui `require`.

## 4. Jalankan aplikasi

Buka `http://localhost/pendaftaran-siswa/`. Isi formulir, simpan, lalu lihat data di daftar. Tombol **Ubah** membuka formulir edit; **Hapus** meminta konfirmasi sebelum menghapus.

## Cara kerja backend dan PHP

1. Browser mengirim formulir dengan metode `POST` ke `simpan.php`.
2. PHP membaca nilai dari `$_POST`, memeriksa kolom wajib, lalu menjalankan perintah `INSERT` MySQL.
3. `config.php` menjadi jembatan koneksi PHP dan MySQL menggunakan `mysqli`.
4. `index.php` meminta daftar dengan `SELECT`, mengulang hasilnya, lalu mengirim HTML kembali ke browser.
5. `edit.php` mengambil satu data berdasarkan `id`; `perbarui.php` menjalankan `UPDATE`; `hapus.php` menjalankan `DELETE`.
6. Query yang mengandung data pengguna menggunakan prepared statement (`?` dan `bind_param`) agar nilai input tidak disatukan langsung ke perintah SQL. Teks yang ditampilkan di halaman dilewatkan ke `htmlspecialchars` melalui fungsi `e()`.

## Jika terjadi masalah

- Halaman tidak terbuka: pastikan Apache menyala dan folder berada di `htdocs/pendaftaran-siswa`.
- Koneksi database gagal: pastikan MySQL menyala, nama database sudah dibuat, dan nilai host/pengguna/kata sandi di `config.php` sesuai.
- `mysqli` tidak ditemukan: aktifkan ekstensi `mysqli` pada PHP yang dipakai, lalu mulai ulang Apache.
- Gaya tampilan tanpa internet tetap berfungsi, tetapi huruf khusus dari Google Fonts akan diganti font bawaan browser.

## Referensi dan konsep

- [Petani Kode — Tutorial PHP dan MySQL: Membuat Aplikasi CRUD (Pendaftaran Siswa Baru)](https://www.petanikode.com/tutorial-php-mysql/): acuan alur database, koneksi `mysqli`, formulir, daftar data, dan CRUD. Contoh di sini disusun ulang dengan prepared statement dan escaping keluaran.
- [Fajar Baskoro — PHP Hypertext Preprocessor](https://fajarbaskoro.blogspot.com/2017/04/php-hypertext-prepocessor.html): tautan materi PHP yang diberikan.
- [Boy Eep — Backend dan PHP Hypertext Preprocessor](https://boyeep.blogspot.com/2026/11/backend-dan-php-hypertext-prepocessor.html): referensi backend yang diberikan. Halaman Blogspot tersebut tidak dapat dibaca oleh alat penelusuran pada saat penyusunan; panduan mengikuti konsep PHP backend dasar dan alur Petani Kode.
