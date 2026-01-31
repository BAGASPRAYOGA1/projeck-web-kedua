<?php
include "koneksi.php";
$id = $_GET['id'];

// Ambil data jadwal berdasarkan id
$sql = $koneksi->query("SELECT * FROM jadwal_latihan WHERE id_jadwal='$id'") or die($koneksi->error);
$row = $sql->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Jadwal Latihan</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-5">
    <h2>Edit Jadwal Latihan</h2>
    <form action="proses-edit-jadwal.php" method="POST">
        <!-- ID Jadwal (hidden) -->
        <input type="hidden" name="id_jadwal" value="<?= $row['id_jadwal']; ?>">

        <!-- Hari -->
        <div class="form-group">
            <label for="hari">Hari:</label>
            <select class="form-control" name="hari" required>
                <option value="Senin" <?= ($row['hari']=="Senin")?"selected":""; ?>>Senin</option>
                <option value="Selasa" <?= ($row['hari']=="Selasa")?"selected":""; ?>>Selasa</option>
                <option value="Rabu" <?= ($row['hari']=="Rabu")?"selected":""; ?>>Rabu</option>
                <option value="Kamis" <?= ($row['hari']=="Kamis")?"selected":""; ?>>Kamis</option>
                <option value="Jumat" <?= ($row['hari']=="Jumat")?"selected":""; ?>>Jumat</option>
                <option value="Sabtu" <?= ($row['hari']=="Sabtu")?"selected":""; ?>>Sabtu</option>
                <option value="Minggu" <?= ($row['hari']=="Minggu")?"selected":""; ?>>Minggu</option>
            </select>
        </div>

        <!-- Waktu -->
        <div class="form-group">
            <label for="waktu">Waktu:</label>
            <input type="text" class="form-control" name="waktu" value="<?= $row['waktu']; ?>" required>
        </div>

        <!-- Kelompok Usia -->
        <div class="form-group">
            <label for="kelompok_usia">Kelompok Usia:</label>
            <input type="text" class="form-control" name="kelompok_usia" value="<?= $row['kelompok_usia']; ?>" required>
        </div>

        <!-- Materi Latihan -->
        <div class="form-group">
            <label for="materi_latihan">Materi Latihan:</label>
            <input type="text" class="form-control" name="materi_latihan" value="<?= $row['materi_latihan']; ?>" required>
        </div>

        <!-- Pelatih -->
        <div class="form-group">
            <label for="pelatih">Pelatih:</label>
            <input type="text" class="form-control" name="pelatih" value="<?= $row['pelatih']; ?>" required>
        </div>

        <!-- Tombol -->
        <button type="submit" class="btn btn-primary" name="update">Update Jadwal</button>
        <a href="jadwal.php" class="btn btn-secondary">Kembali</a>
    </form>
</div>
</body>
</html>