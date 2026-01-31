<?php include "koneksi.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Jadwal Latihan</title>
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2>Tambah Jadwal Latihan</h2>
    <form method="post" action="">
        <!-- Hari -->
        <div class="form-group">
            <label>Hari</label>
            <select name="hari" class="form-control" required>
                <option value="">-- Pilih Hari --</option>
                <option value="Senin">Senin</option>
                <option value="Selasa">Selasa</option>
                <option value="Rabu">Rabu</option>
                <option value="Kamis">Kamis</option>
                <option value="Jumat">Jumat</option>
                <option value="Sabtu">Sabtu</option>
                <option value="Minggu">Minggu</option>
            </select>
        </div>

        <!-- Waktu -->
        <div class="form-group">
            <label>Waktu</label>
            <input type="text" name="waktu" class="form-control" placeholder="Contoh: 15.30 - 17.00" required>
        </div>

        <!-- Kelompok Usia -->
        <div class="form-group">
            <label>Kelompok Usia</label>
            <input type="text" name="kelompok_usia" class="form-control" placeholder="Contoh: U-10, U-12, Semua Usia" required>
        </div>

        <!-- Materi Latihan -->
        <div class="form-group">
            <label>Materi Latihan</label>
            <input type="text" name="materi_latihan" class="form-control" placeholder="Contoh: Dribbling, Passing & Kontrol Bola" required>
        </div>

        <!-- Pelatih -->
        <div class="form-group">
            <label>Pelatih</label>
            <input type="text" name="pelatih" class="form-control" placeholder="Contoh: Coach Budi & Maualana" required>
        </div>

        <!-- Tombol -->
        <button type="submit" name="simpan" class="btn btn-success">Simpan</button>
        <a href="jadwal.php" class="btn btn-secondary">Kembali</a>
    </form>
</div>

<?php
if(isset($_POST['simpan'])){
    $hari          = $_POST['hari'];
    $waktu         = $_POST['waktu'];
    $kelompok_usia = $_POST['kelompok_usia'];
    $materi        = $_POST['materi_latihan'];
    $pelatih       = $_POST['pelatih'];

    $sql = $koneksi->query("INSERT INTO jadwal_latihan(hari, waktu, kelompok_usia, materi_latihan, pelatih) 
                            VALUES('$hari','$waktu','$kelompok_usia','$materi','$pelatih')");

    if($sql){
        echo "<script>alert('Jadwal berhasil ditambahkan');window.location='jadwal.php';</script>";
    } else {
        echo "Error: " . $koneksi->error;
    }
}
?>
</body>
</html>