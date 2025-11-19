<?php

include '../tools/connection.php';

if (isset($_POST['update'])) {

    $userId = $_POST['userId'];
    $userKode = $_POST['userKode'];
    $userNama = $_POST['userNama'];
    $userPassword = $_POST['userPassword'];
    $userRole = $_POST['userRole'];

    // Validasi input tidak boleh kosong
    if (empty($userKode) || empty($userNama) || empty($userPassword) || empty($userRole)) {
        echo "<script>
                alert('Semua field harus diisi!');
                window.location='userView.php'
                </script>";
        exit;
    }

    // Query update data dengan user_role
    $query = $conn->query("UPDATE ta_user SET user_kode = '$userKode', user_nama = '$userNama', user_password = '$userPassword', user_role = '$userRole' WHERE user_id = '$userId'");

    if ($query === true) {
        echo "<script>
                alert('Data Berhasil Disimpan');
                window.location='userView.php'
                </script>";
    } else {
        // Menampilkan error dari MySQL
        die('MySQL error : ' . mysqli_error($conn));
    }
}
?>
