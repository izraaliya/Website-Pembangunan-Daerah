<?php 
include '../tools/connection.php';

if (isset($_POST['save'])) {
    $skalaKode = $_POST['skalaKode'];
    $kriKode = $_POST['kriKode'];
    $skalaBobot = $_POST['skalaBobot'];
    $skalaKeterangan = $_POST['skalaKeterangan'];

    // echo $skalaKode . '<br>' . $kriKode . '<br>' . $skalaBobot . '<br>' . $skalaKeterangan;
    if ($kriKode == 'Pilih Kriteria...' || $skalaBobot == 'Choose...') {
        echo "<script>
                alert('Kriteria atau Skala Kriteria bobot belum dipilih !!!');
                window.location='skalaKriteriaView.php'
                </script>";
    } else {

        $query = $conn->query("INSERT INTO ta_skalakriteria(skalakriteria_kode, kriteria_kode, skalakriteria_bobot, skalakriteria_keterangan) VALUES ('$skalaKode', '$kriKode', '$skalaBobot', '$skalaKeterangan')");

        if ($query == True) {
            echo "<script>
                        alert('Data Berhasil Disimpan');
                        window.location='skalaKriteriaView.php'
                        </script>";
        } else {
            die('MySQL error : ' . mysqli_error($conn));
        }
    }
}
?>
