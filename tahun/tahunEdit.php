<?php
include '../tools/connection.php';

if (isset($_POST['update'])) {
    $tahunId = $_POST['tahunId'];
    $tahunNama = $_POST['tahunNama'];

    $query = $conn->query("UPDATE ta_tahun SET tahun_nama='$tahunNama' WHERE tahun_id='$tahunId'");

    if ($query) {
        echo "<script>
                alert('Data Tahun Berhasil Diupdate');
                window.location='tahunView.php'
              </script>";
    } else {
        die('MySQL error : ' . mysqli_errno($conn));
    }
}
?>
