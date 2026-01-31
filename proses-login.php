<?php
session_start();
include "koneksi.php";

$username = $_POST['username'];
$password = $_POST['password'];

// Ambil data admin dari DB
$sql = "SELECT * FROM admin WHERE username='$username'";
$result = mysqli_query($conn, $sql);

if ($result && mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);

    // Jika password belum di-hash, langsung bandingkan
    if ($password == $row['password']) {
        $_SESSION['admin'] = $row['username'];
        echo "<script>
                alert('Login berhasil!');
                window.location.href='dashboard.php';
              </script>";
    } else {
        echo "<script>
                alert('Password salah!');
                window.location.href='login-admin.php';
              </script>";
    }
} else {
    echo "<script>
            alert('Username tidak ditemukan!');
            window.location.href='login-admin.php';
          </script>";
}
?>