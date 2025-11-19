<?php

include '../tools/connection.php';

if (isset($_POST['update'])) {
    $altId = $_POST['altId']; // This should match the name of the hidden input
    $altKode = $_POST['altKode'];
    $altNama = $_POST['altNama'];
    $altDeskripsi = $_POST['altDeskripsi'];
    $tahunId = $_POST['altTahun'];

    $query = $conn->query("UPDATE ta_alternatif SET alternatif_kode = '$altKode', alternatif_nama = '$altNama', alternatif_deskripsi = '$altDeskripsi', tahun_id = '$tahunId' WHERE alternatif_id = '$altId'");

    if ($query == true) {
        echo "<script>
                alert('Data Berhasil Disimpan');
                window.location='alternatifView.php'
              </script>";
    } else {
        die('MySQL error : ' . mysqli_error($conn));
    }
}
?>
