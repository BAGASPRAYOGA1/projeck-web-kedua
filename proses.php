<?php
include "koneksi.php";

// Ambil data dari form
$nama        = $_POST['nama'];
$posisi      = $_POST['posisi'];
$no_punggung = $_POST['no_punggung'];
$tinggi_badan = $_POST['tinggi_badan'];
$berat_badan = $_POST['berat_badan'];
$angkatan    = $_POST['angkatan'];
$gol         = $_POST['gol'];
$status      = $_POST['status'];

// Query insert ke tabel pemain
$sql = "INSERT INTO pemain (nama, posisi, no_punggung, tinggi_badan, berat_badan, angkatan, gol, status)
        VALUES ('$nama', '$posisi', '$no_punggung', '$tinggi_badan', '$berat_badan', '$angkatan', '$gol', '$status')";

if ($koneksi->query($sql) === TRUE) {
    echo "<script>
            alert('Data pemain berhasil disimpan!');
            window.location.href='tampil-pemain.php';
          </script>";
} else {
    echo "Error: " . $sql . "<br>" . $koneksi->error;
}

$koneksi->close();
?>