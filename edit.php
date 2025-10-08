<?php include "db.php"; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Edit Siswa</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
  <h3>Edit Data Siswa</h3>
  <?php
  $id = $_GET['id'];
  $q = mysqli_query($conn, "SELECT * FROM siswa WHERE id=$id");
  $r = mysqli_fetch_assoc($q);
  ?>
  <form method="post" class="card p-4 shadow-sm">
    <input class="form-control mb-2" name="nis" value="<?= $r['nis'] ?>" required>
    <input class="form-control mb-2" name="nama" value="<?= $r['nama'] ?>" required>
    <input class="form-control mb-2" name="kelas" value="<?= $r['kelas'] ?>">
    <input class="form-control mb-2" name="mata_pelajaran" value="<?= $r['mata_pelajaran'] ?>">
    <textarea class="form-control mb-2" name="alamat"><?= $r['alamat'] ?></textarea>
    <input class="form-control mb-3" type="date" name="tanggal_lahir" value="<?= $r['tanggal_lahir'] ?>">
    <button class="btn btn-warning" name="update">Update</button>
    <a href="index.php" class="btn btn-secondary">Kembali</a>
  </form>

  <?php
  if (isset($_POST['update'])) {
    $nis = $_POST['nis'];
    $nama = $_POST['nama'];
    $kelas = $_POST['kelas'];
    $mapel = $_POST['mata_pelajaran'];
    $alamat = $_POST['alamat'];
    $tgl = $_POST['tanggal_lahir'];
    $update = "UPDATE siswa SET nis='$nis', nama='$nama', kelas='$kelas',
               mata_pelajaran='$mapel', alamat='$alamat', tanggal_lahir='$tgl' WHERE id=$id";
    if (mysqli_query($conn, $update)) {
      echo "<script>alert('Data berhasil diupdate');window.location='index.php';</script>";
    } else {
      echo "Error: " . mysqli_error($conn);
    }
  }
  ?>
</div>
</body>
</html>