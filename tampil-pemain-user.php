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
          <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#bs-example-navbar-collapse-1" aria-expanded="false">
            <span class="sr-only">Toggle Nav</span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
          </button>
          <a class="navbar-brand" href="index.html">Putra Karya Footbal Academy</a>
    
            </div>
        <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
          <ul class="nav navbar-nav navbar-right">
            <li >
							<a href="index.php"><span class="glyphicon glyphicon-home"></span> Home </span></a>
						</li>
            <li>
							<a href="tentang.php"><span class="glyphicon glyphicon-info-sign"></span> About</a>
						</li>
            <li>
							<a href="galery.php"><span class="glyphicon glyphicon-picture"></span> Galery</a>
						</li>
             <li>
							<a href="kontak.php"><span class="glyphicon glyphicon-pencil"></span> Daftar</a>
						</li>
           <li class="nav-item">
  <a class="nav-link" href="tampil-pemain-user.php">
    <span class="glyphicon glyphicon-user"></span> Pemain
  </a>
</li>
<li class="nav-item">
  <a class="nav-link" href="login-admin.php">
    <span class="glyphicon glyphicon-lock"></span> Admin
  </a>
</li>
			</ul>
        </div>
      </div>
    </nav>

<?php include 'koneksi.php'; ?>    

<div class="container mt-4">
    <br> 
    <br>
    <br>
    <center><h1>Data Pemain</h1></center>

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
            <th>Asist</th>
            <th>status</th>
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
        </tr>
        <?php } ?>
        </tbody>
    </table>
</div>

<div class="container text-center" style="margin-top: 30px;">
  <h3>Ayo Bergabung Bersama Kami!</h3>
  <p>Kembangkan bakat sepak bola anak Anda bersama pelatih berpengalaman dan fasilitas terbaik.</p>
  <a href="kontak.php" class="btn btn-primary">Daftar Sekarang</a>
</div>
<br>
<br>
<br>
<!-- Kontak -->
<div class="container">
  <div class="row">
    <div class="col-md-12 text-center mb-4">
      <h1>Kontak Kami</h1>
    </div>
  </div>
  <div class="row">
    <div class="col-md-4 text-center mb-3">
      <h2><span class="glyphicon glyphicon-home"></span> Alamat</h2>
      <p>Jl. Batang Belo<br>Sumatra, Indonesia</p>
    </div>
    <div class="col-md-4 text-center mb-3">
      <h2><span class="glyphicon glyphicon-earphone"></span> Telepon</h2>
      <p>(021) 123-4567<br>0812-3456-7890</p>
    </div>
    <div class="col-md-4 text-center mb-3">
      <h2><span class="glyphicon glyphicon-envelope"></span> Email</h2>
      <p>infopukaracademy@gmail.com</p>
    </div>
  </div>
</div>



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
$(document).ready(function() {
    $('#dataTable').DataTable();
});
</script>

</body>
</html>