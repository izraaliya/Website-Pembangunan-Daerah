<?php
// koneksi
include '../tools/connection.php';
// header
include '../blade/header.php';

if (!isset($_SESSION['matrix'])) {
    die("Matriks tidak ditemukan dalam session.");
}

$matrix = $_SESSION['matrix'];
$jumlahKriteria = count(value: $matrix);

// Ambil nama kriteria dan ID kriteria dari database
$result = $conn->query("SELECT kriteria_id, kriteria_nama FROM ta_kriteria");
$kriteria = [];
while ($row = $result->fetch_assoc()) {
    $kriteria[$row['kriteria_nama']] = $row['kriteria_id'];
}

$jumlahKriteria = count($kriteria);

// 1. Konversi Bobot Perbandingan Menjadi TFN
function convertToTFN($matrix, $jumlahKriteria) {
    $TFNMatrix = [];
    for ($i = 0; $i < $jumlahKriteria; $i++) {
        for ($j = 0; $j < $jumlahKriteria; $j++) {
            if ($i == $j) {
              // Jika elemen berada di diagonal (perbandingan kriteria dengan dirinya sendiri)
                $TFNMatrix[$i][$j] = [1, 1, 1];
            // Jika nilai perbandingan >= 1 (normal, tidak berupa kebalikan)
            } else {
                $value = $matrix[$i][$j];
                if ($value >= 1) {
                    $TFNMatrix[$i][$j] = [$value - 1, $value, $value + 1];
              // Jika nilai perbandingan < 1 (nilai berupa kebalikan)       
                } else {
                    $inverseValue = $matrix[$j][$i];
                    // TFN dihitung berdasarkan kebalikan dari nilai
                    $TFNMatrix[$i][$j] = [1 / ($inverseValue + 1), 1 / $inverseValue, 1 / ($inverseValue - 1)];
                }
            }
        }
    }
    return $TFNMatrix;
}

// 2. Menghitung Fuzzy Synthetic Extent dan Invers Total
function calculateFuzzySyntheticExtentAndInverse($TFNMatrix, $jumlahKriteria) {
    // Menjumlahkan nilai (L,M,U) pada setiap baris kriteria
    $S = []; // Untuk menyimpan hasil S
    $totalL = $totalM = $totalU = 0; // Inisialisasi total

    for ($i = 0; $i < $jumlahKriteria; $i++) {
        $sumL = $sumM = $sumU = 0;
        for ($j = 0; $j < $jumlahKriteria; $j++) {
            $sumL += $TFNMatrix[$i][$j][0];
            $sumM += $TFNMatrix[$i][$j][1];
            $sumU += $TFNMatrix[$i][$j][2];
        }
    // Menjumlahkan nilai setiap L, setiap M, setiap U
        $S[$i] = [number_format($sumL, 3), number_format($sumM, 3), number_format($sumU, 3)];
        $totalL += $sumL; // Menjumlahkan total Sum L
        $totalM += $sumM; // Menjumlahkan total Sum M
        $totalU += $sumU; // Menjumlahkan total Sum U
    }

    // Menghitung invers total
    $invSum = [
        $totalU > 0 ? number_format(1 / $totalU, 3) : 0, // U ke L
        $totalM > 0 ? number_format(1 / $totalM, 3) : 0, // M ke M (tidak berubah)
        $totalL > 0 ? number_format(1 / $totalL, 3) : 0  // L ke U
    ];

    $results = []; // Untuk menyimpan hasil akhir
    //Loop ini mengambil nilai L (Lower), M (Middle), dan U (Upper) dari 
    //setiap elemen $S, agar dapat digunakan dalam perhitungan lebih lanjut.
    foreach ($S as $i => $value) {
        $L = $value[0];
        $M = $value[1];
        $U = $value[2];
    // Mengalikan invers nilai fuzzy L, M, U ---Hitung hasil akhir untuk setiap kriteria berdasarkan L dan U dengan invers

        // Bulatkan hasil invers
        $L_inv = number_format($L * $invSum[0], 3); // L' = L / invers U
        $M_inv = number_format($M * $invSum[1], 3); // M' = M / invers M
        $U_inv = number_format($U * $invSum[2], 3); // U' = U / invers L

        $S[$i] = [$L_inv, $M_inv, $U_inv]; // Simpan hasil
    }

    return [$S, $invSum, $results]; // Kembalikan hasil S, invers, dan hasil akhir
}

// 3. Menghitung Degree of Possibility
// Menghitung Degree of Possibility dan menampilkan langkah perhitungannya
function calculateDegreeOfPossibility($S1, $S2) {
    if ($S1[1] >= $S2[1]) {
        return 1;
    } elseif ($S2[0] >= $S1[2]) {
        return 0;
    } else {
        $degree = ($S2[0] - $S1[2]) / (($S1[1] - $S1[2]) - ($S2[1] - $S2[0]));
        return number_format($degree, 3);
    }
}


// 4. lanjutan calculateDegreeOfPossibility juga , Menghitung Bobot Kriteria
function calculateWeights($S, $jumlahKriteria) {
    $weights = array_fill(0, $jumlahKriteria, PHP_INT_MAX);
    for ($i = 0; $i < $jumlahKriteria; $i++) {
        for ($j = 0; $j < $jumlahKriteria; $j++) {
            if ($i != $j) {
                // Hitung Degree of Possibility antara kriteria ke-$i dan ke-$j
                $weights[$i] = min($weights[$i], calculateDegreeOfPossibility($S[$i], $S[$j]));
            }
        }
    }

    // Normalisasi bobot
    $total = array_sum($weights);
    if ($total > 0) {
        for ($i = 0; $i < $jumlahKriteria; $i++) {
            $weights[$i] /= $total;
        }
    }

    return $weights;
}

// Implementasi proses perhitungan fuzzy
$TFNMatrix = convertToTFN($matrix, $jumlahKriteria);
list($S, $invSum, $results) = calculateFuzzySyntheticExtentAndInverse($TFNMatrix, $jumlahKriteria);
$weights = calculateWeights($S, $jumlahKriteria);

// Simpan hasil ke session
$_SESSION['weights'] = $weights;

// Jika tombol Simpan ditekan
if (isset($_POST['save'])) {
    if (!isset($_SESSION['weights'])) {
        die("Bobot tidak ditemukan dalam session.");
    }

    $weights = $_SESSION['weights'];

    // Iterate over each weight and save it to the database
    foreach ($weights as $index => $bobot) {
        // Ambil ID kriteria berdasarkan indeks
        $kriteria_id = array_values($kriteria)[$index]; 
        
        // Bulatkan bobot menjadi tiga angka di belakang koma
        $bobot = number_format($bobot, 3, '.', ''); // Format bobot

        // Siapkan dan eksekusi pernyataan update
        $stmt = $conn->prepare("UPDATE ta_kriteria SET kriteria_bobot = ? WHERE kriteria_id = ?");
        $stmt->bind_param("di", $bobot, $kriteria_id);
        
        if (!$stmt->execute()) {
            echo "<div class='alert alert-danger'>Error saving weight for kriteria_id $kriteria_id: " . $stmt->error . "</div>";
        }
    }

    echo "<div class='alert alert-success'>Bobot kriteria berhasil disimpan ke database.</div>";
    header("Location: hitungBobotKriteriaView.php");
    exit();
}
?>

<div class="container mt-5">
    <div class="card">
        <div class="card">
            <?php include '../blade/namaProgram.php'; ?>
        </div>
        <?php include '../blade/nav.php'; ?>
        
        <div class="container mt-5">
            <h2 class="text-center mb-4">Hasil Perhitungan Bobot Kriteria</h2>

            <h3>TFN Matrix</h3>
            <table class="table table-bordered">
                <thead>
                    <tr><th></th>
                    <?php foreach ($kriteria as $key => $id): ?>
                        <th><?php echo htmlspecialchars($key); ?></th>
                    <?php endforeach; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php for ($i = 0; $i < $jumlahKriteria; $i++): ?>
                        <tr><th><?php echo htmlspecialchars(array_keys($kriteria)[$i]); ?></th>
                        <?php for ($j = 0; $j < $jumlahKriteria; $j++): ?>
                            <td>[<?php echo number_format($TFNMatrix[$i][$j][0], 3); ?>, <?php echo number_format($TFNMatrix[$i][$j][1], 3); ?>, <?php echo number_format($TFNMatrix[$i][$j][2], 3); ?>]</td>
                        <?php endfor; ?>
                        </tr>
                    <?php endfor; ?>
                </tbody>
            </table>

            <h3>Invers Total</h3>
            <table class="table table-bordered">
                <thead>
                    <tr><th>U'</th><th>M'</th><th>L'</th></tr>
                </thead>
                <tbody>
                    <tr>
                        <td><?php echo number_format($invSum[0], 3); ?></td>
                        <td><?php echo number_format($invSum[1], 3); ?></td>
                        <td><?php echo number_format($invSum[2], 3); ?></td>
                    </tr>
                </tbody>
            </table>

            <h3>Fuzzy Synthetic Extent (S)</h3>
            <table class="table table-bordered">
                <thead>
                    <tr><th>Kriteria</th><th>Sum L</th><th>Sum M</th><th>Sum U</th></tr>
                </thead>
                <tbody>
                    <?php for ($i = 0; $i < $jumlahKriteria; $i++): ?>
                        <tr><td><?php echo htmlspecialchars(array_keys($kriteria)[$i]); ?></td>
                        <td><?php echo number_format($S[$i][0], 3); ?></td>
                        <td><?php echo number_format($S[$i][1], 3); ?></td>
                        <td><?php echo number_format($S[$i][2], 3); ?></td></tr>
                    <?php endfor; ?>
                </tbody>
            </table>

            <h3>Degree of Possibility</h3>
            <table class="table" style="border-collapse: collapse; width: 100%;">
                <thead>
                    <tr>
                        <th style="border: 1px solid #dee2e6; padding: 8px; text-align: center;">Kriteria</th>
                        <th style="border: 1px solid #dee2e6; padding: 8px; text-align: center;">Degree of Possibility</th>
                        <th style="border: 1px solid #dee2e6; padding: 8px; text-align: center;">Nilai</th>
                        <th style="border: 1px solid #dee2e6; padding: 8px; text-align: center;">Nilai Minimum</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $total = 0; // Variabel untuk menyimpan total nilai minimum
                    for ($i = 0; $i < $jumlahKriteria; $i++): 
                        $minValue = INF; // Inisialisasi nilai minimum untuk setiap kriteria
                        $firstRow = true; // Menandai baris pertama
                    ?>
                        <?php for ($j = 0; $j < $jumlahKriteria; $j++): ?>
                            <?php if ($i != $j): // Tidak menampilkan perbandingan dengan diri sendiri ?>
                                <tr>
                                    <?php if ($firstRow): ?>
                                        <td rowspan="<?php echo $jumlahKriteria - 1; ?>" style="border: 1px solid #dee2e6; padding: 8px;">
                                            <?php echo htmlspecialchars(array_keys($kriteria)[$i]); ?>
                                        </td>
                                        <?php $firstRow = false; ?>
                                    <?php endif; ?>
                                    <td style="border: 1px solid #dee2e6; padding: 8px;">V(S<?php echo $i + 1; ?> >= S<?php echo $j + 1; ?>)</td>
                                    <td style="border: 1px solid #dee2e6; padding: 8px;">
                                        <?php 
                                        $value = calculateDegreeOfPossibility($S[$i], $S[$j]); // Menghitung nilai Degree of Possibility
                                        echo $value;
                                        $minValue = min($minValue, $value); // Menyimpan nilai minimum
                                        ?>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        <?php endfor; ?>
                        <!-- Tambahkan baris khusus untuk menampilkan nilai minimum -->
                        <tr>
                            <td colspan="3" style="text-align: center; padding: 8px;"><strong>Nilai Minimum</strong></td>
                            <td style="border: 1px solid #dee2e6; padding: 8px; text-align: center;"><?php echo $minValue; ?></td>
                            <?php $total += $minValue; // Menambahkan nilai minimum ke total ?>
                        </tr>
                    <?php endfor; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="3" style="text-align: right; padding: 8px;"><strong>Total</strong></td>
                        <td style="border: 1px solid #dee2e6; padding: 8px; text-align: center;"><strong><?php echo $total; ?></strong></td>
                    </tr>
                </tfoot>
            </table>




            <h3>Bobot Kriteria</h3>
            <table class="table table-bordered">
                <thead>
                    <tr><th>Kriteria</th><th>Bobot</th></tr>
                </thead>
                <tbody>
                    <?php for ($i = 0; $i < $jumlahKriteria; $i++): ?>
                        <tr>
                            <td><?php echo htmlspecialchars(array_keys($kriteria)[$i]); ?></td>
                            <td><?php echo number_format($weights[$i], 3); ?></td>
                        </tr>
                    <?php endfor; ?>
                </tbody>
            </table>

            <form method="POST">
                <button type="submit" name="save" class="btn btn-primary">Simpan Bobot ke Database</button>
            </form>
        </div>
    </div>
</div>

