<?php

include '../tools/connection.php';

$tahunId = $_GET['id'];

$query = $conn->query("DELETE FROM ta_tahun WHERE tahun_id='$tahunId'");

if ($query == true) {
    echo "<script>
        alert('Data Tahun Berhasil Dihapus');
        window.location='tahunView.php'
       </script>";
} else {
    die('MySQL error : ' . mysqli_errno($conn));
}
?>
