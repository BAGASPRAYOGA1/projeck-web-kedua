<?php
include "koneksi.php";

$id = $_GET['id'];

// Query hapus data pemain
$sql = "DELETE FROM pemain WHERE id_pemain='$id'";

if ($koneksi->query($sql) === TRUE) {
    echo "<script>
            alert('Data pemain berhasil dihapus!');
            window.location.href='tampil-pemain.php';
          </script>";
} else {
    echo "Error: " . $sql . "<br>" . $koneksi->error;
}

$koneksi->close();
?>