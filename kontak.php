<!DOCTYPE html>
<html>
  <head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Putra Karya Footbal Academy</title>
     <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
		
		<link href="bootstrap/css/styles.css" rel="stylesheet">
		<style>
      body {
        padding-top: 60px; 

      }

      

        body {
            font-family: 'Arial', sans-serif;
            
        }
       

		</style>
  </head>
  <body>
	<!-- Awal script Navbar -->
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
    </nav><!-- Akhir script Navbar -->
		
		
		

    

   <!-- Formulir -->
<div class="container">
  <h2 class="text-center"><span class="glyphicon glyphicon-pencil"></span> Formulir Pendaftaran</h2>
  <p class="text-center text-muted">Silakan isi data dengan benar untuk mendaftar di Putra Karya Football Academy.</p>
   <form action="proses-daftar.php" method="POST" enctype="multipart/form-data">
    <div class="form-group">
      <label>Nama Lengkap</label>
      <input type="text" name="nama_lengkap" class="form-control" required>
    </div>
    <div class="form-group">
      <label>Nama Orang Tua / Wali</label>
      <input type="text" name="nama_ortu" class="form-control" required>
    </div>
    <div class="form-group">
      <label>Umur</label>
      <input type="number" name="umur" class="form-control" required>
    </div>
    <div class="form-group">
      <label>Tinggi Badan (cm)</label>
      <input type="number" name="tinggi" class="form-control" required>
    </div>
    <div class="form-group">
      <label>No Telepon</label>
      <input type="tel" name="telepon" class="form-control" required>
    </div>
    <div class="form-group">
      <label>Alamat Email</label>
      <input type="email" name="email" class="form-control" required>
    </div>
    <div class="form-group">
      <label>Posisi yang Diminati</label>
      <select name="posisi" class="form-control">
        <option>Kiper</option>
        <option>Bek</option>
        <option>Gelandang</option>
        <option>Penyerang</option>
      </select>
    </div>
    <div class="form-group">
      <label>Upload Foto Diri</label>
      <input type="file" name="foto" class="form-control">
    </div>
    <button type="submit" class="btn btn-success">Kirim</button>
    <button type="reset" class="btn btn-danger">Batal</button>
  </form>

</div>

		<div class="container">
			 <div class="row">
                <div class="col-md-12">
                   <center><h1>Kontak Kami</h1></center> 
                </div>
		</div>

            <div class="row">
                <div class="col-md-4 text-center mb-3">
                    <h2><span class="glyphicon glyphicon-home"></span> Alamat</h2>
                    <p>Jl.Batang Belo<br>Sumatra, Indonesia</p>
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

			<div class="container">
             <div class="row">
			<div class="col-md-12">
				<center>Copyright &copy 2025 Website Putra Karya Footbal Academy, design with <span class="glyphicon glyphicon-copyright-mark"></span> by Bagas Prayoga<br/>
				
				<label class="label label-danger">PERHATIAN:</label>Semua informasi di halaman ini memiliki hak cipta, anda tidak diperkenankan untuk menyebarluaskan tanpa seijin pengelola website
				</center>
			</div>
			</div>
		</div>
          
		
	</body>
</html>