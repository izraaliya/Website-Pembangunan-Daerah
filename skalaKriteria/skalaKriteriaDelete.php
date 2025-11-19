<?php

include '../tools/connection.php';

$skalaId = $_GET['id'];

$query = $conn->query("DELETE FROM ta_skalakriteria WHERE skalakriteria_id='$skalaId'");

if ($query == True) {
    echo "<script>
                alert('Data Berhasil Dihapus');
                window.location='skalaKriteriaView.php'
                </script>";
} else {
    die('MySQL error : ' . mysqli_error($conn));
}
?>
