<?php include "db.php"; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Data Siswa</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">

  <div class="d-flex justify-content-between align-items-center mb-3">
    <h2>📚 Data Siswa</h2>
    <a href="add.php" class="btn btn-primary">+ Tambah Siswa</a>
  </div>

  <!-- 🔍 Form Pencarian -->
  <form method="get" class="mb-3 d-flex" style="max-width:400px;">
    <input type="text" name="cari" class="form-control me-2" placeholder="Cari nama atau NIS..." value="<?= isset($_GET['cari']) ? $_GET['cari'] : '' ?>">
    <button class="btn btn-success">Cari</button>
  </form>

  <table class="table table-bordered table-striped">
    <thead class="table-dark">
      <tr>
        <th>No</th><th>NIS</th><th>Nama</th><th>Kelas</th><th>Mata Pelajaran</th>
        <th>Alamat</th><th>Tanggal Lahir</th><th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $no = 1;
      $where = "";
      if (isset($_GET['cari']) && $_GET['cari'] != '') {
        $keyword = mysqli_real_escape_string($conn, $_GET['cari']);
        $where = "WHERE nama LIKE '%$keyword%' OR nis LIKE '%$keyword%'";
      }

      $result = mysqli_query($conn, "SELECT * FROM siswa $where ORDER BY id DESC");
      if (mysqli_num_rows($result) == 0) {
        echo "<tr><td colspan='8' class='text-center text-muted'>Data tidak ditemukan</td></tr>";
      } else {
        while($row = mysqli_fetch_assoc($result)) {
          echo "<tr>
            <td>".$no++."</td>
            <td>".$row['nis']."</td>
            <td>".$row['nama']."</td>
            <td>".$row['kelas']."</td>
            <td>".$row['mata_pelajaran']."</td>
            <td>".$row['alamat']."</td>
            <td>".$row['tanggal_lahir']."</td>
            <td>
              <a href='edit.php?id=".$row['id']."' class='btn btn-warning btn-sm'>Edit</a>
              <a href='delete.php?id=".$row['id']."' class='btn btn-danger btn-sm' onclick='return confirm(\"Hapus data ini?\")'>Hapus</a>
            </td>
          </tr>";
        }
      }
      ?>
    </tbody>
  </table>
</div>
</body>
</html>