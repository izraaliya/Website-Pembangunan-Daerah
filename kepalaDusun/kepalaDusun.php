<?php
session_start();

// Cek apakah user sudah login dan memiliki role kepalaDusun
if (!isset($_SESSION["login_user"]) || $_SESSION["user_role"] !== 'kepala dusun') {
    // Jika belum login sebagai kepalaDusun, redirect ke halaman login
    header("location: ../login/userLogin.php");
    exit();
}

// Jika user adalah kepalaDusun, redirect ke halaman ranking
header("location: ../home/home.php");
exit();
?>
