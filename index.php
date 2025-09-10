<?php
require 'dbconfig.php';
$result = mysqli_query($conn, "SELECT * FROM peserta ORDER BY id_peserta DESC");
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Daftar Peserta</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container">
    <h2>Daftar Peserta</h2>
    <a class="btn" href="create.php">+ Tambah Peserta</a>
    <table>
      <thead>
        <tr><th>ID</th><th>Nama</th><th>Sekolah</th><th>Jurusan</th><th>No HP</th><th>Alamat</th><th>Aksi</th></tr>
      </thead>
      <tbody>
      <?php while($row = mysqli_fetch_assoc($result)): ?>
        <tr>
          <td><?=htmlspecialchars($row['id_peserta'])?></td>
          <td><?=htmlspecialchars($row['nama'])?></td>
          <td><?=htmlspecialchars($row['sekolah'])?></td>
          <td><?=htmlspecialchars($row['jurusan'])?></td>
          <td><?=htmlspecialchars($row['no_hp'])?></td>
          <td><?=htmlspecialchars($row['alamat'])?></td>
          <td>
            <a href="edit.php?id=<?= $row['id_peserta'] ?>">Edit</a> |
            <a href="delete.php?id=<?= $row['id_peserta'] ?>" onclick="return confirm('Hapus data ini?')">Hapus</a>
          </td>
        </tr>
      <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</body>
</html>
