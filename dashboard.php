<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login-admin.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Admin</title>
<link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="bootstrap/css/styles.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2>Selamat datang, <?= $_SESSION['admin']; ?>!</h2>
    <a href="tampil-pemain.php" class="btn btn-info">Kelola Pemain</a>
    <a href="logout.php" class="btn btn-danger">Logout</a>
     <a href="jadwal.php" class="btn btn-info">Kelola Jadwal</a>
      <a href="daftar-admin.php" class="btn btn-info">Kelola Daftar</a>
</div>
</body>
</html>