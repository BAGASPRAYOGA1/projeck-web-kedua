<!DOCTYPE html>
<html>
<head>
    <title>Data Jadwal Latihan</title>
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

<?php include 'koneksi.php'; ?>

<div class="container mt-4">
    <br><br><br>
    <center><h1>Data Jadwal Latihan</h1></center>

    <div class="text-right mb-3">
        <a href="tambah-jadwal.php" class="btn btn-primary">
            <span class="glyphicon glyphicon-plus"></span> Tambah Jadwal
        </a>
    </div>

    <table id="dataTable" class="table table-striped table-bordered">
        <thead>
        <tr>
            <th>No</th>
            <th>Hari</th>
            <th>Waktu</th>
            <th>Kelompok Usia</th>
            <th>Materi Latihan</th>
            <th>Pelatih</th>
            <th>Aksi</th>
        </tr>
        </thead>
        <tbody>
        <?php
        $no = 1;
        $sql = mysqli_query($conn, "SELECT * FROM jadwal_latihan ORDER BY id_jadwal ASC") or die(mysqli_error($conn));
while ($row = mysqli_fetch_assoc($sql)) {
            ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= $row['hari']; ?></td>
                <td><?= $row['waktu']; ?></td>
                <td><?= $row['kelompok_usia']; ?></td>
                <td><?= $row['materi_latihan']; ?></td>
                <td><?= $row['pelatih']; ?></td>
                <td>
                    <a href="edit-jadwal.php?id=<?= $row['id_jadwal']; ?>" class="btn btn-warning btn-sm">Edit</a>
                    <a href="hapus-jadwal.php?id=<?= $row['id_jadwal']; ?>" 
                       onclick="return confirm('Yakin hapus data ini?')" 
                       class="btn btn-danger btn-sm">Hapus</a>
                </td>
            </tr>
        <?php } ?>
        </tbody>
    </table>
</div>

<center><a href="dashboard.php" class="btn btn-info">Kembali</a></center>




<!-- Footer -->
<div class="container">
  <div class="row">
    <div class="col-md-12">
      <center>
        Copyright &copy; 2025 Website Putra Karya Football Academy,
        design by Bagas Prayoga<br/>
        <label class="label label-danger">PERHATIAN:</label>
        Semua informasi di halaman ini memiliki hak cipta, anda tidak diperkenankan untuk menyebarluaskan tanpa seijin pengelola website
      </center>
    </div>
  </div>
</div>


<script src="bootstrap/js/jquery.min.js"></script>
<script src="bootstrap/js/bootstrap.min.js"></script>
<script src="DataTables/datatables.min.js"></script>
<script>
    $(document).ready(function () {
        $('#dataTable').DataTable();
    });
</script>

</body>
</html>