<?php

// Koneksi
include '../tools/connection.php';

// Ambil data kriteria dari tabel
$result = $conn->query("SELECT * FROM ta_kriteria");
$kriteria = [];
while ($row = $result->fetch_assoc()) {
    $kriteria[] = $row;
}
$jumlahKriteria = count($kriteria);

// Ambil data dari form
$matrix = [];
for ($i = 0; $i < $jumlahKriteria; $i++) {
    for ($j = 0; $j < $jumlahKriteria; $j++) {
        // Ambil nilai dari input
        $matrix[$i][$j] = ($i == $j) ? 1 : $_POST["matrix_{$i}_{$j}"];
    }
}

// Menampilkan Matriks Perbandingan
echo "<h3>Matriks Perbandingan</h3><pre>";
print_r($matrix);
echo "</pre>";

// 1. Menghitung jumlah kolom untuk matriks normalisasi
$sumColumns = array_fill(0, $jumlahKriteria, 0);
for ($j = 0; $j < $jumlahKriteria; $j++) {
    for ($i = 0; $i < $jumlahKriteria; $i++) {
        $sumColumns[$j] += $matrix[$i][$j];
    }
}
echo "<h3>Jumlah Kolom untuk Matriks Normalisasi</h3><pre>";
print_r($sumColumns);
echo "</pre>";

// 2. Matriks Normalisasi
$normalizedMatrix = [];
for ($i = 0; $i < $jumlahKriteria; $i++) {
    for ($j = 0; $j < $jumlahKriteria; $j++) {
        $normalizedMatrix[$i][$j] = round($matrix[$i][$j] / $sumColumns[$j], 3);
    }
}
echo "<h3>Matriks Normalisasi</h3><pre>";
print_r($normalizedMatrix);
echo "</pre>";

// 3. Vektor Prioritas (Rata-rata Baris dari Matriks Normalisasi)
$priorityVector = [];
for ($i = 0; $i < $jumlahKriteria; $i++) {
    $priorityVector[$i] = round(array_sum($normalizedMatrix[$i]) / $jumlahKriteria, 3);
}
echo "<h3>Vektor Prioritas</h3><pre>";
print_r($priorityVector);
echo "</pre>";

// 4. Menghitung λ_max menggunakan perkalian Matriks Perbandingan x Vektor Prioritas
$matrixPriorityVector = [];
for ($i = 0; $i < $jumlahKriteria; $i++) {
    $matrixPriorityVector[$i] = round($sumColumns[$i] * $priorityVector[$i], 3); // Bulatkan hingga 3 desimal
}

// Tampilkan hasil perkalian
echo "<h3>Hasil Perkalian Jumlah Kolom dan Vektor Prioritas</h3><pre>";
print_r($matrixPriorityVector);
echo "</pre>";

// Menghitung λ_max
$lambdaMax = array_sum($matrixPriorityVector);
$lambdaMax = round($lambdaMax, 3); // Bulatkan hasilnya

echo "<h3>λ_max</h3><pre>";
echo $lambdaMax;
echo "</pre>";

// 5. Menghitung CI (Consistency Index)
$CI = round(($lambdaMax - $jumlahKriteria) / ($jumlahKriteria - 1), 3);
echo "<h3>Consistency Index (CI)</h3><pre>";
echo $CI;
echo "</pre>";

// 6. Menghitung CR (Consistency Ratio)
$RI = [0, 0, 0.58, 0.90, 1.12, 1.24, 1.32, 1.41, 1.45, 1.49];
$CR = round($CI / $RI[$jumlahKriteria - 1], 3);
echo "<h3>Consistency Ratio (CR)</h3><pre>";
echo $CR;
echo "</pre>";

// Menyimpan data dalam session
session_start();
$_SESSION['weights'] = $priorityVector;
$_SESSION['CR'] = $CR;
$_SESSION['matrix'] = $matrix;

// Redirect ke halaman view
header("Location: hitungBobotKriteriaView.php");
exit();
?>