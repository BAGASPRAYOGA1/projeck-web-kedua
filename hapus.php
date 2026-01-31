<?php
include "koneksi.php";
$id = $_GET['id'];

$sql = "DELETE FROM daftar WHERE id=$id";
if (mysqli_query($conn, $sql)) {
    header("Location: daftar-admin.php");
} else {
    echo "Error: " . mysqli_error($conn);
}
?>