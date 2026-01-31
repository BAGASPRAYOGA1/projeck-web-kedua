<!DOCTYPE html>
<html>
<head>
    <title>Data Pemain (User)</title>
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
    <center><h1>Data Pemain</h1></center>

    <div class="text-right mb-3">
        <a href="tambah-pemain.php" class="btn btn-primary">
            <span class="glyphicon glyphicon-plus"></span> Tambah Pemain
        </a>
    </div>

   <table id="dataTable" class="table table-striped table-bordered">
    <thead>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Posisi</th>
            <th>No Punggung</th>
            <th>Tinggi Badan</th>
            <th>Berat Badan</th>
            <th>Angkatan</th>
            <th>Gol</th>
            <th>Assist</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $sql = mysqli_query($conn, "SELECT * FROM pemain ORDER BY id_pemain ASC") or die(mysqli_error($conn));
while ($row = mysqli_fetch_assoc($sql)) {
        ?>
        <tr>
            <td><?= $row['id_pemain']; ?></td>
            <td><?= $row['nama']; ?></td>
            <td><?= $row['posisi']; ?></td>
            <td><?= $row['no_punggung']; ?></td>
            <td><?= $row['tinggi_badan']; ?> cm</td>
            <td><?= $row['berat_badan']; ?> kg</td>
            <td><?= $row['angkatan']; ?></td>
            <td><?= $row['gol']; ?></td>
            <td><?= $row['assist']; ?></td>
            <td><?= $row['status']; ?></td>
            <td>
                <a href="edit-pemain.php?id=<?= $row['id_pemain']; ?>" class="btn btn-warning btn-sm">Edit</a>
                <a href="hapus-pemain.php?id=<?= $row['id_pemain']; ?>" 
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