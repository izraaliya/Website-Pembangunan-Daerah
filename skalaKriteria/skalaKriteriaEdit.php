<?php

include '../tools/connection.php';

if (isset($_POST['update'])) {

    $skalaId = $_POST['skalaKriId'];
    $skalaKode = $_POST['skalaKriKode'];
    $kriKode = $_POST['kriKode'];
    $skalaKeterangan = $_POST['skalaKriKeterangan'];
    $skalaBobot = $_POST['skalaKriBobot'];
    
    

    echo $skalaId . '<br>' . $skalaKode . '<br>' . $kriKode . '<br>' . $skalaKeterangan . '<br>' . $skalaBobot;

    $query = $conn->query("UPDATE ta_skalakriteria SET skalakriteria_kode = '$skalaKode', kriteria_kode = '$kriKode', skalakriteria_keterangan = '$skalaKeterangan', skalakriteria_bobot = '$skalaBobot' WHERE skalakriteria_id='$skalaId'");

    if ($query == True) {
        echo "<script>
                alert('Data Berhasil Disimpan');
                window.location='skalaKriteriaView.php'
                </script>";
    } else {
        die('MySQL error : ' . mysqli_error($conn));
    }
}
?>
