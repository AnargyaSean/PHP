CREATE DATABASE IF NOT EXISTS pendaftaran_siswa
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE pendaftaran_siswa;

CREATE TABLE IF NOT EXISTS calon_siswa (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  alamat TEXT NOT NULL,
  jenis_kelamin ENUM('Laki-laki', 'Perempuan') NOT NULL,
  agama VARCHAR(30) NOT NULL,
  sekolah_asal VARCHAR(120) NOT NULL,
  dibuat_pada TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
