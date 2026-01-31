<?php
include "koneksi.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama_lengkap = $_POST['nama_lengkap'];
    $nama_ortu    = $_POST['nama_ortu'];
    $umur         = $_POST['umur'];
    $tinggi       = $_POST['tinggi'];
    $telepon      = $_POST['telepon'];
    $email        = $_POST['email'];
    $posisi       = $_POST['posisi'];

    $foto = $_FILES['foto']['name'];
    $tmp  = $_FILES['foto']['tmp_name'];
    $path = "uploads/" . $foto;

    if (!is_dir("uploads")) {
        mkdir("uploads");
    }

    if ($foto != "" && move_uploaded_file($tmp, $path)) {
        $sql = "INSERT INTO daftar (nama_lengkap, nama_ortu, umur, tinggi, telepon, email, posisi, foto)
                VALUES ('$nama_lengkap','$nama_ortu','$umur','$tinggi','$telepon','$email','$posisi','$foto')";
    } else {
        $sql = "INSERT INTO daftar (nama_lengkap, nama_ortu, umur, tinggi, telepon, email, posisi)
                VALUES ('$nama_lengkap','$nama_ortu','$umur','$tinggi','$telepon','$email','$posisi')";
    }

     if (mysqli_query($conn, $sql)) {
        echo "
        <div style='text-align:center; margin-top:50px; font-family:Arial;'>
            <h3 style='color:green;'>Pendaftaran berhasil!</h3>
            <a href='kontak.php' class='btn btn-primary' style='padding:10px 20px; font-size:16px; text-decoration:none;'>
                Kembali ke Form
            </a>
        </div>
        ";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

?>