<?php
session_start(); // Mulai sesi jika belum dimulai

// Hapus semua data sesi
session_unset();

// Hancurkan sesi
session_destroy();

// Redirect ke halaman login setelah logout
header("Location: userLogin.php");
exit();
?>
