<?php include "db.php"; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Tambah Siswa</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
  <h3>Tambah Data Siswa</h3>
  <form method="post" class="card p-4 shadow-sm">
    <input class="form-control mb-2" placeholder="NIS" name="nis" required>
    <input class="form-control mb-2" placeholder="Nama" name="nama" required>
    <input class="form-control mb-2" placeholder="Kelas" name="kelas">
    <input class="form-control mb-2" placeholder="Mata Pelajaran" name="mata_pelajaran">
    <textarea class="form-control mb-2" placeholder="Alamat" name="alamat"></textarea>
    <input class="form-control mb-3" type="date" name="tanggal_lahir">
    <button class="btn btn-success" name="submit">Simpan</button>
    <a href="index.php" class="btn btn-secondary">Kembali</a>
  </form>

  <?php
  if (isset($_POST['submit'])) {
    $nis = $_POST['nis'];
    $nama = $_POST['nama'];
    $kelas = $_POST['kelas'];
    $mapel = $_POST['mata_pelajaran'];
    $alamat = $_POST['alamat'];
    $tgl = $_POST['tanggal_lahir'];

    $sql = "INSERT INTO siswa (nis, nama, kelas, mata_pelajaran, alamat, tanggal_lahir)
            VALUES ('$nis','$nama','$kelas','$mapel','$alamat','$tgl')";
    if (mysqli_query($conn, $sql)) {
      echo "<script>alert('Data berhasil disimpan');window.location='index.php';</script>";
    } else {
      echo "Error: " . mysqli_error($conn);
    }
  }
  ?>
</div>
</body>
</html>