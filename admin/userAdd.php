<?php
include '../tools/connection.php';

if (isset($_POST['save'])) {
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

    // Query insert data dengan user_role
    $query = $conn->query("INSERT INTO ta_user(user_kode, user_nama, user_password, user_role) VALUES('$userKode', '$userNama', '$userPassword', '$userRole')");
    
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
