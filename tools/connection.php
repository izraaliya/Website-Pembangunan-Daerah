<?php
// Koneksi
$conn = mysqli_connect("localhost", "root", "", "db_wpfahp2");
// Cek
if (!$conn) {
    die("Gagal terkoneksi : " . mysqli_connect_error());
}
