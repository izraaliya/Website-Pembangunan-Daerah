<?php
// Mulai session
session_start();

// Cek apakah user sudah login dan memiliki role admin
if (!isset($_SESSION["login_user"]) || $_SESSION["user_role"] !== 'admin') {
    // Jika belum login sebagai admin, redirect ke halaman login admin
    header("location: ../login/userLogin.php");
    exit();
}
?>

<?php
// Koneksi database
include '../tools/connection.php';
// Header
include '../blade/header.php';
?>

<div class="container">
    <div class="card">
        <div class="card-header bg-info">
            <h3 class="text-center">Sistem Pendukung Keputusan Perangkingan Penerima Bantuan Usaha Mikro Kecil dan Menengah (UMKM)</h3>
        </div>
        <!-- Navigasi Admin -->
        <?php include '../blade/navAdmin.php' ?>
        
        <!-- Body -->
        <div class="card-body">
            <div class="row">
                <div class="col-lg-1"></div>
                <div class="col-lg-10 shadow py-3">
                    <!-- Judul Halaman -->
                    <p class="text-center fw-bold">Halaman Admin</p>
                    <hr>
                    <div class="row">
                        <div class="col-1"></div>
                        <div class="col-10">
                            <p>Selamat datang di Halaman Admin. Di sini Anda dapat mengelola data penerima bantuan UMKM.</p>
                        </div>
                        <div class="col-1"></div>
                    </div>
                </div>
                <div class="col-lg-1"></div>
            </div>
        </div>
    </div>
</div>

<?php include '../blade/footer.php' ?>
