# Aplikasi Pendaftaran Siswa Baru

Pada tugas ini, saya membuat aplikasi pendaftaran siswa baru menggunakan PHP dan MySQL. Aplikasi ini memiliki fitur untuk menambah, melihat, mengubah, dan menghapus data siswa (CRUD).

Berkas koneksi PHP ke MySQL ada di `includes/config.php`. Halaman dan proses pengelolaan data ada di folder `api`.

## Yang dibutuhkan

- XAMPP, yang berisi Apache, PHP, dan MySQL/MariaDB.
- Browser dan editor teks.

## 1. Menjalankan XAMPP

Pasang XAMPP, lalu buka XAMPP Control Panel dan nyalakan **Apache** serta **MySQL**. Setelah itu, salin seluruh folder aplikasi ke `htdocs/pendaftaran-siswa` di dalam folder XAMPP.

Contoh lokasi folder di Windows:

```text
C:\xampp\htdocs\pendaftaran-siswa
```

## 2. Membuat database dan tabel

1. Buka `http://localhost/phpmyadmin`.
2. Pilih tab **Import**, lalu pilih berkas `database.sql` dari folder aplikasi.
3. Tekan **Import** atau **Go** untuk menjalankan berkas tersebut.

Database `pendaftaran_siswa` dan tabel `calon_siswa` akan dibuat. Tabel ini menyimpan nama, alamat, jenis kelamin, agama, sekolah asal, dan waktu pendaftaran. Kolom `id` akan terisi otomatis sebagai nomor unik setiap siswa.

Kalau tidak ingin memakai fitur **Import**, buka tab **SQL** di phpMyAdmin, salin isi `database.sql`, lalu jalankan.

## 3. Menghubungkan PHP dengan MySQL

Buka `includes/config.php`. Pengaturan awal menggunakan host `localhost`, pengguna `root`, kata sandi kosong, dan database `pendaftaran_siswa`. Pengaturan ini biasanya sesuai untuk XAMPP yang digunakan secara lokal. Jika MySQL Anda memakai kata sandi, sesuaikan bagian `$password`.

Di berkas ini, PHP membuat koneksi ke MySQL menggunakan `mysqli`. Pengaturan `utf8mb4` digunakan agar teks, termasuk tulisan berbahasa Indonesia, tersimpan dengan baik. Skrip di folder `api` memuat berkas koneksi dengan perintah:

```php
require __DIR__ . '/../includes/config.php';
```

## 4. Menjalankan aplikasi

Setelah Apache dan MySQL aktif, buka alamat berikut di browser:

```text
http://localhost/pendaftaran-siswa/
```

Isi formulir untuk menambahkan data siswa. Data yang berhasil disimpan akan muncul di daftar pendaftar. Tombol **Ubah** digunakan untuk memperbarui data, sedangkan tombol **Hapus** akan meminta konfirmasi sebelum menghapusnya.

## Cara kerja PHP dan backend

1. Pengguna mengisi formulir dan mengirimkannya dengan metode `POST`.
2. PHP membaca data dari `$_POST`, memeriksa isian, lalu menyimpan data ke MySQL menggunakan perintah `INSERT`.
3. `includes/config.php` menghubungkan PHP dengan database menggunakan `mysqli`.
4. `index.php` mengambil data dengan perintah `SELECT`, lalu menampilkannya di halaman.
5. `edit.php` mengambil data siswa berdasarkan `id`. `perbarui.php` menyimpan perubahan dengan `UPDATE`, sedangkan `hapus.php` menghapus data dengan `DELETE`.
6. Data dari pengguna dikirim ke database menggunakan prepared statement. Sebelum ditampilkan di halaman, teks diproses dengan `htmlspecialchars` melalui fungsi `e()`.

## Jika terjadi masalah

- Jika halaman tidak terbuka, pastikan Apache sudah aktif dan folder aplikasi berada di `htdocs/pendaftaran-siswa`.
- Jika koneksi database gagal, pastikan MySQL aktif serta pengaturan host, pengguna, kata sandi, dan nama database di `includes/config.php` sudah sesuai.
- Jika muncul pesan bahwa `mysqli` tidak ditemukan, aktifkan ekstensi `mysqli` pada PHP, lalu mulai ulang Apache.
- Aplikasi tetap bisa dibuka tanpa internet. Namun, font dari Google Fonts akan diganti dengan font bawaan browser.

## Referensi

- [Petani Kode — Tutorial PHP dan MySQL: Membuat Aplikasi CRUD (Pendaftaran Siswa Baru)](https://www.petanikode.com/tutorial-php-mysql/). Saya menggunakan tutorial ini sebagai acuan untuk memahami database, koneksi `mysqli`, formulir, dan proses CRUD. Kode aplikasi ini saya susun kembali dengan prepared statement dan pengamanan keluaran.
- [Fajar Baskoro — PHP Hypertext Preprocessor](https://fajarbaskoro.blogspot.com/2017/04/php-hypertext-prepocessor.html). Tautan ini menjadi salah satu referensi materi PHP.
