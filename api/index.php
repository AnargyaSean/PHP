<?php
require __DIR__ . '/../includes/config.php';

$result = $db->query('SELECT id, nama, alamat, jenis_kelamin, agama, sekolah_asal, dibuat_pada FROM calon_siswa ORDER BY id DESC');
$pesan = $_GET['status'] ?? '';
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Pendaftaran Siswa Baru</title>
  <link rel="stylesheet" href="/style.css">
</head>
<body>
  <main class="container">
    <header class="hero">
      <p class="eyebrow">Penerimaan Peserta Didik</p>
      <h1>Pendaftaran Siswa Baru</h1>
      <p>Isi data calon siswa dengan benar. Data tersimpan di database sekolah.</p>
    </header>

    <?php if ($pesan === 'berhasil'): ?>
      <div class="notice">Data berhasil disimpan.</div>
    <?php elseif ($pesan === 'diubah'): ?>
      <div class="notice">Data berhasil diperbarui.</div>
    <?php elseif ($pesan === 'dihapus'): ?>
      <div class="notice">Data berhasil dihapus.</div>
    <?php elseif ($pesan === 'gagal'): ?>
      <div class="notice error">Data belum dapat diproses. Periksa kembali isian Anda.</div>
    <?php endif; ?>

    <section class="card">
      <h2>Formulir pendaftaran</h2>
      <form action="/api/simpan.php" method="post">
        <label for="nama">Nama lengkap</label>
        <input id="nama" name="nama" type="text" maxlength="100" required>

        <label for="alamat">Alamat</label>
        <textarea id="alamat" name="alamat" rows="3" required></textarea>

        <label>Jenis kelamin</label>
        <div class="choices">
          <label><input type="radio" name="jenis_kelamin" value="Laki-laki" required> Laki-laki</label>
          <label><input type="radio" name="jenis_kelamin" value="Perempuan"> Perempuan</label>
        </div>

        <label for="agama">Agama</label>
        <select id="agama" name="agama" required>
          <option value="">Pilih agama</option>
          <option>Islam</option><option>Kristen</option><option>Katolik</option>
          <option>Hindu</option><option>Buddha</option><option>Konghucu</option>
        </select>

        <label for="sekolah_asal">Sekolah asal</label>
        <input id="sekolah_asal" name="sekolah_asal" type="text" maxlength="120" required>

        <button type="submit">Simpan pendaftaran</button>
      </form>
    </section>

    <section class="card">
      <div class="section-heading">
        <div><p class="eyebrow">Data masuk</p><h2>Daftar calon siswa</h2></div>
        <span class="count"><?= $result->num_rows ?> siswa</span>
      </div>
      <?php if ($result->num_rows === 0): ?>
        <p class="empty">Belum ada pendaftar. Data yang dikirim melalui formulir akan muncul di sini.</p>
      <?php else: ?>
        <div class="table-wrap"><table>
          <thead><tr><th>Nama</th><th>Informasi</th><th>Sekolah asal</th><th>Aksi</th></tr></thead>
          <tbody>
          <?php while ($siswa = $result->fetch_assoc()): ?>
            <tr>
              <td><strong><?= e($siswa['nama']) ?></strong><small><?= e($siswa['jenis_kelamin']) ?> · <?= e($siswa['agama']) ?></small></td>
              <td><?= nl2br(e($siswa['alamat'])) ?></td>
              <td><?= e($siswa['sekolah_asal']) ?></td>
              <td class="actions"><a href="edit.php?id=<?= (int)$siswa['id'] ?>">Ubah</a>
                <form class="inline" action="hapus.php" method="post" onsubmit="return confirm('Hapus data siswa ini?')">
                  <input type="hidden" name="id" value="<?= (int)$siswa['id'] ?>">
                  <button class="link-button" type="submit">Hapus</button>
                </form>
              </td>
            </tr>
          <?php endwhile; ?>
          </tbody>
        </table></div>
      <?php endif; ?>
    </section>
    <footer>Contoh pembelajaran PHP dan MySQL · Pendaftaran siswa</footer>
  </main>
</body>
</html>
