<?php
include '../tools/connection.php';

if (isset($_POST['save'])) {
    $tahunNama = $_POST['tahunNama'];

    // Auto-generate tahun_id if needed, or use an auto-increment field in the database
    $tahunId = null; // Assuming it's auto-incremented in the database

    $query = $conn->query("INSERT INTO ta_tahun (tahun_nama) VALUES ('$tahunNama')");

    if ($query) {
        echo "<script>
                alert('Data Tahun Berhasil Disimpan');
                window.location='tahunView.php'
              </script>";
    } else {
        die('MySQL error : ' . mysqli_errno($conn));
    }
}
?>
