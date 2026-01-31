<?php
include "koneksi.php";

if(isset($_POST['update'])){
    $id       = $_POST['id_jadwal'];
    $hari     = $_POST['hari'];
    $waktu    = $_POST['waktu'];
    $kelompok = $_POST['kelompok_usia'];
    $materi   = $_POST['materi_latihan'];
    $pelatih  = $_POST['pelatih'];

    $sql = $koneksi->query("UPDATE jadwal_latihan SET 
                hari='$hari',
                waktu='$waktu',
                kelompok_usia='$kelompok',
                materi_latihan='$materi',
                pelatih='$pelatih'
            WHERE id_jadwal='$id'");

    if($sql){
        echo "<script>alert('Jadwal berhasil diupdate');window.location='jadwal.php';</script>";
    } else {
        echo "Error: " . $koneksi->error;
    }
}
?>