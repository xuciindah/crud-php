<?php
require 'dbconfig.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $_POST['nama'] ?? '';
    $sekolah = $_POST['sekolah'] ?? '';
    $jurusan = $_POST['jurusan'] ?? '';
    $no_hp = $_POST['no_hp'] ?? '';
    $alamat = $_POST['alamat'] ?? '';

    $stmt = mysqli_prepare($conn, "INSERT INTO peserta (nama,sekolah,jurusan,no_hp,alamat) VALUES (?,?,?,?,?)");
    mysqli_stmt_bind_param($stmt, "sssss", $nama, $sekolah, $jurusan, $no_hp, $alamat);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    header('Location: index.php');
    exit;
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Tambah Peserta</title><link rel="stylesheet" href="style.css"></head>
<body>
  <div class="container">
    <h2>Tambah Peserta</h2>
    <form method="post">
      <label>Nama</label><input name="nama" required>
      <label>Sekolah</label><input name="sekolah" required>
      <label>Jurusan</label><input name="jurusan" required>
      <label>No HP</label><input name="no_hp" required>
      <label>Alamat</label><input name="alamat" required>
      <button type="submit" class="btn">Simpan</button>
      <a href="index.php" class="btn secondary">Batal</a>
    </form>
  </div>
</body>
</html>
