<?php
require __DIR__ . '/../includes/config.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: index.php'); exit; }

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
$nama = trim($_POST['nama'] ?? '');
$alamat = trim($_POST['alamat'] ?? '');
$jenisKelamin = $_POST['jenis_kelamin'] ?? '';
$agama = trim($_POST['agama'] ?? '');
$sekolahAsal = trim($_POST['sekolah_asal'] ?? '');
if (!$id || $nama === '' || $alamat === '' || !in_array($jenisKelamin, ['Laki-laki', 'Perempuan'], true) || $agama === '' || $sekolahAsal === '') {
    header('Location: index.php?status=gagal'); exit;
}

$stmt = $db->prepare('UPDATE calon_siswa SET nama = ?, alamat = ?, jenis_kelamin = ?, agama = ?, sekolah_asal = ? WHERE id = ?');
$stmt->bind_param('sssssi', $nama, $alamat, $jenisKelamin, $agama, $sekolahAsal, $id);
$stmt->execute();
header('Location: index.php?status=diubah');
exit;
