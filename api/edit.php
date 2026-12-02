<?php
require __DIR__ . '/../includes/config.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) { header('Location: index.php'); exit; }

$stmt = $db->prepare('SELECT nama, alamat, jenis_kelamin, agama, sekolah_asal FROM calon_siswa WHERE id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$siswa = $stmt->get_result()->fetch_assoc();
if (!$siswa) { http_response_code(404); exit('Data siswa tidak ditemukan.'); }
?>
<!doctype html>
<html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Ubah Data Siswa</title><link rel="stylesheet" href="/style.css"></head>
<body><main class="container narrow"><header class="hero"><p class="eyebrow">Perbarui data</p><h1>Ubah pendaftaran</h1><p>Periksa kembali informasi calon siswa.</p></header>
<section class="card"><form action="perbarui.php" method="post">
  <input type="hidden" name="id" value="<?= (int)$id ?>">
  <label for="nama">Nama lengkap</label><input id="nama" name="nama" maxlength="100" value="<?= e($siswa['nama']) ?>" required>
  <label for="alamat">Alamat</label><textarea id="alamat" name="alamat" rows="3" required><?= e($siswa['alamat']) ?></textarea>
  <label>Jenis kelamin</label><div class="choices">
    <label><input type="radio" name="jenis_kelamin" value="Laki-laki" <?= $siswa['jenis_kelamin'] === 'Laki-laki' ? 'checked' : '' ?> required> Laki-laki</label>
    <label><input type="radio" name="jenis_kelamin" value="Perempuan" <?= $siswa['jenis_kelamin'] === 'Perempuan' ? 'checked' : '' ?>> Perempuan</label>
  </div>
  <label for="agama">Agama</label><select id="agama" name="agama" required>
    <?php foreach (['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu'] as $agama): ?>
      <option <?= $siswa['agama'] === $agama ? 'selected' : '' ?>><?= e($agama) ?></option>
    <?php endforeach; ?>
  </select>
  <label for="sekolah_asal">Sekolah asal</label><input id="sekolah_asal" name="sekolah_asal" maxlength="120" value="<?= e($siswa['sekolah_asal']) ?>" required>
  <button type="submit">Simpan perubahan</button><a class="back-link" href="index.php">Kembali</a>
</form></section></main></body></html>
