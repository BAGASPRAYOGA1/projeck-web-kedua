<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Putra Karya Football Academy</title>
  <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="bootstrap/css/styles.css" rel="stylesheet">
  <style>
    body {
      padding-top: 60px;
      font-family: 'Arial', sans-serif;

          
    .carousel .item img {
      height: 500px;       
      object-fit: cover;   
      width: 100%;
    }
   
    .carousel-caption {
      bottom: 50px;
    }

    }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-default navbar-fixed-top" id="scrollspy">
  <div class="container">
    <div class="navbar-header">
      <button type="button" class="navbar-toggle collapsed" data-toggle="collapse"
              data-target="#bs-example-navbar-collapse-1" aria-expanded="false">
        <span class="sr-only">Toggle Nav</span>
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>
      </button>
      <a class="navbar-brand" href="index.html">Putra Karya Football Academy</a>
    </div>
    <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
      <ul class="nav navbar-nav navbar-right">
        <li class="active"><a href="index.php"><span class="glyphicon glyphicon-home"></span> Home</a></li>
        <li><a href="tentang.php"><span class="glyphicon glyphicon-info-sign"></span> About</a></li>
        <li><a href="galery.php"><span class="glyphicon glyphicon-picture"></span> Galery</a></li>
        <li><a href="kontak.php"><span class="glyphicon glyphicon-pencil"></span> Daftar</a></li>
        <li><a href="tampil-pemain-user.php"><span class="glyphicon glyphicon-user"></span> Pemain</a></li>
        <li><a href="login-admin.php"><span class="glyphicon glyphicon-lock"></span> Admin</a></li>
      </ul>
    </div>
  </div>
</nav>
<!-- End Navbar -->

<!-- Carousel -->
<div class="container">
  <div id="carousel" class="carousel slide" data-ride="carousel">
    <!-- Indikator -->
    <ol class="carousel-indicators">
      <li data-target="#carousel" data-slide-to="0" class="active"></li>
      <li data-target="#carousel" data-slide-to="1"></li>
      
    </ol>

    <!-- Isi Carousel -->
    <div class="carousel-inner">
      <div class="item active">
        <img src="images/gambar 1.jpeg" alt="Slide 1" class="img-responsive" style="width:100%;">
        <div class="carousel-caption">
          <h2>Putra Karya Football Academy</h2>
          <h4>Desa Kota Datar</h4>
          <a href="tentang.php" class="btn btn-primary">Baca Lebih Lanjut</a>
        </div>
      </div>
     
      <div class="item">
        <img src="images/gambar 4.jpeg" alt="Slide 4" class="img-responsive" style="width:100%;">
        <div class="carousel-caption">
           <h2>Putra Karya Football Academy</h2>
          <h4>Desa Kota Datar</h4>
          <a href="tentang.php" class="btn btn-primary">Baca Lebih Lanjut</a>
        </div>
      </div>
    </div>

    <!-- Kontrol -->
    <a class="left carousel-control" href="#carousel" data-slide="prev">
      <span class="glyphicon glyphicon-chevron-left"></span>
    </a>
    <a class="right carousel-control" href="#carousel" data-slide="next">
      <span class="glyphicon glyphicon-chevron-right"></span>
    </a>
  </div>
</div>

<br><br>

<!-- Fasilitas -->
<div class="container">
  <div class="panel panel-default">
    <div class="panel-body">
      <center><h2 class="text-muted">FASILITAS</h2></center>
      <div class="row">
        <div class="col-md-4">
          <img src="images/lapangan.jpg" alt="Lapangan" class="img-thumbnail img-responsive">
          <center><p><b>Lapangan</b></p></center>
        </div>
        <div class="col-md-4">
          <img src="images/ganti2.jpeg" alt="Ruang Ganti" class="img-thumbnail img-responsive">
          <center><p><b>Ruang Ganti</b></p></center>
        </div>
        <div class="col-md-4">
          <img src="images/kantin.webp" alt="Kantin" class="img-thumbnail img-responsive">
          <center><p><b>Kantin</b></p></center>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Visi & Misi + Testimoni -->
<div class="container">
  <div class="row">
    <div class="col-md-6">
      <div class="panel panel-default">
        <div class="panel-body">
          <center><h3>Visi & Misi</h3></center>
          <p><strong>Visi:</strong> Mencetak pemain sepak bola muda yang berprestasi, disiplin, dan berkarakter.<br>
             Mencetak pemain handal demi menembus kancah nasional maupun internasional.</p>
          <p><strong>Misi:</strong> Menyediakan pelatihan berkualitas, pelatih berpengalaman, dan fasilitas terbaik bagi generasi muda.</p>
        </div>
      </div>
    </div>
    <div class="col-md-6">
      <div class="panel panel-default">
        <div class="panel-body">
          <center><h3>Testimoni</h3></center>
          <blockquote>"Anak saya berkembang pesat sejak bergabung di Putra Karya. Disiplin dan percaya dirinya meningkat!"</blockquote>
          <center><footer>- Ibu Rahma, Orang Tua Peserta</footer></center>
        </div>
      </div>
    </div>
  </div>
</div>


<!-- Jadwal Latihan -->
<?php include 'koneksi.php'; ?>
<div class="container mt-5">
  <div class="text-center mb-4">
    <h2 class="fw-bold text-info">Jadwal Latihan Putra Karya Football Academy</h2>
    <p class="text-muted">Jadwal Latihan Mingguan - Semester 1</p>
  </div>

  <table class="table table-bordered table-striped">
    <thead class="table-dark text-center">
      <tr>
        <th>Hari</th>
        <th>Waktu</th>
        <th>Kelompok Usia</th>
        <th>Materi Latihan</th>
        <th>Pelatih</th>
      </tr>
    </thead>
    <tbody>
      <?php
     $sql = mysqli_query($conn, "SELECT * FROM jadwal_latihan ORDER BY id_jadwal ASC") or die(mysqli_error($conn));
while($row = mysqli_fetch_assoc($sql)){
      ?>
      <tr>
        <td><?= $row['hari']; ?></td>
        <td><?= $row['waktu']; ?></td>
        <td><?= $row['kelompok_usia']; ?></td>
        <td><?= $row['materi_latihan']; ?></td>
        <td><?= $row['pelatih']; ?></td>
      </tr>
      <?php } ?>
    </tbody>
  </table>
</div>

<!-- Ajakan -->
<div class="container text-center" style="margin-top: 30px;">
  <h3>Ayo Bergabung Bersama Kami!</h3>
  <p>Kembangkan bakat sepak bola anak Anda bersama pelatih berpengalaman dan fasilitas terbaik.</p>
  <a href="kontak.php" class="btn btn-primary">Daftar Sekarang</a>
</div>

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