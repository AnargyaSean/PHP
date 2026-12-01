<?php
require __DIR__ . '/../includes/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$nama = trim($_POST['nama'] ?? '');
$alamat = trim($_POST['alamat'] ?? '');
$jenisKelamin = $_POST['jenis_kelamin'] ?? '';
$agama = trim($_POST['agama'] ?? '');
$sekolahAsal = trim($_POST['sekolah_asal'] ?? '');
$genderValid = in_array($jenisKelamin, ['Laki-laki', 'Perempuan'], true);

if ($nama === '' || $alamat === '' || !$genderValid || $agama === '' || $sekolahAsal === '') {
    header('Location: index.php?status=gagal');
    exit;
}

$stmt = $db->prepare('INSERT INTO calon_siswa (nama, alamat, jenis_kelamin, agama, sekolah_asal) VALUES (?, ?, ?, ?, ?)');
$stmt->bind_param('sssss', $nama, $alamat, $jenisKelamin, $agama, $sekolahAsal);
$stmt->execute();
header('Location: index.php?status=berhasil');
exit;
