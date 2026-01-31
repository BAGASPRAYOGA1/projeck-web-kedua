<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login-admin.php");
    exit;
}

include "koneksi.php"; // pastikan file ini ada dan benar

// cek koneksi
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// ambil data
$sql = "SELECT * FROM daftar ORDER BY id ASC";
$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Query gagal: " . mysqli_error($conn));
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Pendaftar</title>
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="DataTables/datatables.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-default navbar-fixed-top" id="scrollspy">
    <div class="container">
        <div class="navbar-header">
            <a class="navbar-brand" href="index.html">Putra Karya Football Academy</a>
        </div>
        <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
            <ul class="nav navbar-nav navbar-right">
                  <li><a href="dashboard.php"><span class="glyphicon glyphicon-home"></span> Dashboard</a></li>
                <li><a href="tampil-pemain.php"><span class="glyphicon glyphicon-user"></span> Data Pemain</a></li>
<li><a href="jadwal.php"><span class="glyphicon glyphicon-calendar"></span> Data Jadwal</a></li>
<li><a href="daftar-admin.php"><span class="glyphicon glyphicon-list-alt"></span> Data Daftar Pemain</a></li>
                <li><a href="logout.php"><span class="glyphicon glyphicon-log-out"></span> Logout</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="container mt-4">
    <br><br><br>
    <center><h1>Data Pendaftar</h1></center>
    <table id="dataTable" class="table table-striped table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Lengkap</th>
                <th>Orang Tua</th>
                <th>Umur</th>
                <th>Tinggi</th>
                <th>Telepon</th>
                <th>Email</th>
                <th>Posisi</th>
                <th>Foto</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $no=1; while ($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= htmlspecialchars($row['nama_lengkap']); ?></td>
                <td><?= htmlspecialchars($row['nama_ortu']); ?></td>
                <td><?= $row['umur']; ?></td>
                <td><?= $row['tinggi']; ?></td>
                <td><?= htmlspecialchars($row['telepon']); ?></td>
                <td><?= htmlspecialchars($row['email']); ?></td>
                <td><?= htmlspecialchars($row['posisi']); ?></td>
                <td>
                    <?php if (!empty($row['foto'])) { ?>
                        <img src="uploads/<?= htmlspecialchars($row['foto']); ?>" width="80">
                    <?php } else { ?>
                        Tidak ada foto
                    <?php } ?>
                </td>
                <td>
                    <a href="edit.php?id=<?= $row['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                    <a href="hapus.php?id=<?= $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus data ini?')">Hapus</a>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>
<script src="bootstrap/js/jquery.min.js"></script>
<script src="DataTables/datatables.min.js"></script>
<script>
$(document).ready(function () {
    $('#dataTable').DataTable();
});
</script>
</body>
</html>