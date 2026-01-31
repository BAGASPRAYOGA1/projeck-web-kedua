<?php
include "koneksi.php";

$id_pemain   = $_POST['id_pemain'];
$nama        = $_POST['nama'];
$posisi      = $_POST['posisi'];
$no_punggung = $_POST['no_punggung'];
$tinggi      = $_POST['tinggi_badan'];
$berat       = $_POST['berat_badan'];
$angkatan    = $_POST['angkatan'];
$gol         = $_POST['gol'];
$assist      = $_POST['assist'];
$status      = $_POST['status'];

// Update data lengkap
$sql = "UPDATE pemain SET 
        nama='$nama', 
        posisi='$posisi', 
        no_punggung='$no_punggung',
        tinggi_badan='$tinggi',
        berat_badan='$berat',
        angkatan='$angkatan',
        gol='$gol',
        assist='$assist',
        status='$status'
        WHERE id_pemain='$id_pemain'";

if ($koneksi->query($sql) === TRUE) {
    echo "<script>
            alert('Data pemain berhasil diupdate!');
            window.location.href='tampil-pemain.php';
          </script>";
} else {
    echo "Error: " . $sql . "<br>" . $koneksi->error;
}

$koneksi->close();
?>