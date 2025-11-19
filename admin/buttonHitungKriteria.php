<?php
// Mulai session
session_start();

// Cek apakah user sudah login dan memiliki role admin
if (!isset($_SESSION["login_user"]) || $_SESSION["user_role"] !== 'admin') {
    // Jika belum login sebagai admin, redirect ke halaman login admin
    header("location: ../login/userLogin.php");
    exit();
}

// Koneksi database
include '../tools/connection.php';
// Header
include '../blade/header.php';
?>

<div class="container">
    <div class="card">
            <!-- judul sistem -->
            <?php include '../blade/namaProgram.php'; ?>
        <!-- nav -->
        <?php include '../blade/nav.php'; ?>


        <?php
        // Periksa status izin akses saat ini
        $permission = $conn->query("SELECT is_allowed FROM permissions WHERE setting_name = 'access_kriteria_button'");
        $currentStatus = $permission->fetch_assoc()['is_allowed'];
        $newStatus = $currentStatus ? 0 : 1; // Menentukan status baru berdasarkan status saat ini

        // Jika admin ingin mengubah izin
        if (isset($_POST['toggle_access'])) {
            $conn->query("UPDATE permissions SET is_allowed = $newStatus WHERE setting_name = 'access_kriteria_button'");
            header("Location: buttonHitungKriteria.php");
            exit;
        }
        ?>

        <!-- Form untuk admin mengatur akses -->
        <div class="card-body">
        <p>Atur izin akses fitur Hitung Bobot Kriteria.</p>
            <form method="post">
                <button type="submit" name="toggle_access" class="btn btn-primary">
                    <?= $currentStatus ? 'Cabut Akses' : 'Beri Akses'; ?>
                </button>
            </form>
        </div>
    </div>
</div>

<?php
// footer
include '../blade/footer.php';
?>
