<?php
// Aktifkan error reporting
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Koneksi ke database
include '../tools/connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ambil data dari form
    $altKode = $_POST['altKode'];
    $altNama = $_POST['altNama'];
    $altDeskripsi = $_POST['altDeskripsi'];
    $tahunId = $_POST['altTahun'];


    // Cek apakah data POST ada dan valid
    if (!empty($altKode) && !empty($altNama) && !empty($tahunId) && !empty($altDeskripsi)) {
        // Query untuk menyimpan data
        $query = $conn->query("INSERT INTO ta_alternatif (alternatif_kode, alternatif_nama, alternatif_deskripsi, tahun_id) VALUES ('$altKode', '$altNama', '$altDeskripsi', '$tahunId')");

        // Cek apakah query berhasil
        if ($query) {
            echo "<script>
                    alert('Data Berhasil Disimpan');
                    window.location='alternatifView.php';
                  </script>";
        } else {
            // Jika ada error dalam query, tampilkan error
            echo "Error: " . mysqli_error($conn);
        }
    } else {
        echo "Semua kolom harus diisi!";
    }
}
?>
