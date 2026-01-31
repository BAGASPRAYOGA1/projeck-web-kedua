<?php
include "koneksi.php";
$id = $_GET['id'];

// Ambil data pemain berdasarkan id
$sql = $koneksi->query("SELECT * FROM pemain WHERE id_pemain='$id'") or die($koneksi->error);
$row = $sql->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Data Pemain</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-5">
    <h2>Edit Data Pemain</h2>
    <form action="proses-edit.php" method="POST">
        <!-- ID Pemain (hidden) -->
        <input type="hidden" name="id_pemain" value="<?= $row['id_pemain']; ?>">

        <!-- Nama -->
        <div class="form-group">
            <label for="nama">Nama Pemain:</label>
            <input type="text" class="form-control" name="nama" value="<?= $row['nama']; ?>" required>
        </div>

        <!-- Posisi -->
        <div class="form-group">
            <label for="posisi">Posisi:</label>
            <select class="form-control" name="posisi" required>
                <option value="Kiper" <?= ($row['posisi']=="Kiper")?"selected":""; ?>>Kiper</option>
                <option value="Bek" <?= ($row['posisi']=="Bek")?"selected":""; ?>>Bek</option>
                <option value="Gelandang" <?= ($row['posisi']=="Gelandang")?"selected":""; ?>>Gelandang</option>
                <option value="Penyerang" <?= ($row['posisi']=="Penyerang")?"selected":""; ?>>Penyerang</option>
            </select>
        </div>

        <!-- Nomor Punggung -->
        <div class="form-group">
            <label for="no_punggung">Nomor Punggung:</label>
            <input type="number" class="form-control" name="no_punggung" value="<?= $row['no_punggung']; ?>" min="1" max="99" required>
        </div>

        <!-- Tinggi Badan -->
        <div class="form-group">
            <label for="tinggi_badan">Tinggi Badan (cm):</label>
            <input type="number" class="form-control" name="tinggi_badan" value="<?= $row['tinggi_badan']; ?>" required>
        </div>

        <!-- Berat Badan -->
        <div class="form-group">
            <label for="berat_badan">Berat Badan (kg):</label>
            <input type="number" class="form-control" name="berat_badan" value="<?= $row['berat_badan']; ?>" required>
        </div>

        <!-- Angkatan -->
        <div class="form-group">
            <label for="angkatan">Angkatan:</label>
            <input type="number" class="form-control" name="angkatan" value="<?= $row['angkatan']; ?>" required>
        </div>

        <!-- Gol -->
        <div class="form-group">
            <label for="gol">Jumlah Gol:</label>
            <input type="number" class="form-control" name="gol" value="<?= $row['gol']; ?>" required>
        </div>

        <!-- Assist -->
        <div class="form-group">
            <label for="assist">Jumlah Assist:</label>
            <input type="number" class="form-control" name="assist" value="<?= $row['assist']; ?>" required>
        </div>

        <!-- Status -->
        <div class="form-group">
            <label for="status">Status:</label>
            <select class="form-control" name="status" required>
                <option value="aktif" <?= ($row['status']=="aktif")?"selected":""; ?>>Aktif</option>
                <option value="cedera" <?= ($row['status']=="cedera")?"selected":""; ?>>Cedera</option>
                <option value="cuti" <?= ($row['status']=="cuti")?"selected":""; ?>>Cuti</option>
            </select>
        </div>

        <!-- Tombol -->
        <button type="submit" class="btn btn-primary" name="update">Update Data</button>
        <a href="tampil-pemain.php" class="btn btn-secondary">Kembali</a>
    </form>
</div>
</body>
</html>