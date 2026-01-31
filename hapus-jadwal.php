<?php
include "koneksi.php"; 


$id = $_GET['id'];


$sql = "DELETE FROM jadwal_latihan WHERE id_jadwal = '$id'";

if ($koneksi->query($sql) === TRUE) {
    echo "<script>
            alert('Data jadwal berhasil dihapus!');
            window.location.href='jadwal.php';
          </script>";
} else {
    echo "Error: " . $koneksi->error;
}

$koneksi->close();
?>