<?php
require 'dbconfig.php';
$id = $_GET['id'] ?? null;
if (!$id) { header('Location: index.php'); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $_POST['nama'] ?? '';
    $sekolah = $_POST['sekolah'] ?? '';
    $jurusan = $_POST['jurusan'] ?? '';
    $no_hp = $_POST['no_hp'] ?? '';
    $alamat = $_POST['alamat'] ?? '';

    $stmt = mysqli_prepare($conn, "UPDATE peserta SET nama=?, sekolah=?, jurusan=?, no_hp=?, alamat=? WHERE id_peserta=?");
    mysqli_stmt_bind_param($stmt, "sssssi", $nama, $sekolah, $jurusan, $no_hp, $alamat, $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    header('Location: index.php');
    exit;
}

// ambil data lama
$stmt = mysqli_prepare($conn, "SELECT * FROM peserta WHERE id_peserta=?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$row = mysqli_fetch_assoc($res);
mysqli_stmt_close($stmt);
if (!$row) { header('Location: index.php'); exit; }
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Edit Peserta</title><link rel="stylesheet" href="style.css"></head>
<body>
  <div class="container">
    <h2>Edit Peserta</h2>
    <form method="post">
      <label>Nama</label><input name="nama" value="<?=htmlspecialchars($row['nama'])?>" required>
      <label>Sekolah</label><input name="sekolah" value="<?=htmlspecialchars($row['sekolah'])?>" required>
      <label>Jurusan</label><input name="jurusan" value="<?=htmlspecialchars($row['jurusan'])?>" required>
      <label>No HP</label><input name="no_hp" value="<?=htmlspecialchars($row['no_hp'])?>" required>
      <label>Alamat</label><input name="alamat" value="<?=htmlspecialchars($row['alamat'])?>" required>
      <button type="submit" class="btn">Update</button>
      <a href="index.php" class="btn secondary">Batal</a>
    </form>
  </div>
</body>
</html>
