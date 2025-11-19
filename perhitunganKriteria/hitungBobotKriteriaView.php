<?php
// koneksi
include '../tools/connection.php';
// header
include '../blade/header.php';
?>

<div class="container">
    <div class="card">
        <div class="card-header">
            <!-- judul sistem -->
            <?php include '../blade/namaProgram.php'; ?>
        </div>
        <!-- nav -->
        <?php include '../blade/nav.php'; ?>
        
        <!-- Konten Halaman -->
        <div class="container mt-3">
            <?php
            if (!isset($_SESSION['weights']) || !isset($_SESSION['CR']) || !isset($_SESSION['matrix'])) {
                $_SESSION['weights'] = null;
                $_SESSION['CR'] = null;
                $_SESSION['matrix'] = null;
            }

            $weights = $_SESSION['weights'];
            $CR = $_SESSION['CR'];
            $matrix = $_SESSION['matrix'];

            // Ambil data kriteria dari tabel
            $result = $conn->query("SELECT * FROM ta_kriteria");
            $kriteria = [];
            while ($row = $result->fetch_assoc()) {
                $kriteria[] = $row;
            }

            // Hitung jumlah kriteria
            $jumlahKriteria = count($kriteria);
            ?>

            <p class="text-left fw-bold" style="font-size: 20px; background-color: #e3f2fd; padding: 10px 40px; width: 100%; display: block; text-align: center;">
            Perhitungan Bobot Kriteria
            </p>
            <hr>
            <p class="text-left fw-bold" style="color: #0d47a1;">Perbandingan Kriteria (Nilai: 1-9)</p>
            <form method="post" action="hitungBobotKriteria.php">
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Kriteria</th>
                                <?php foreach ($kriteria as $value): ?>
                                    <th><?= htmlspecialchars($value['kriteria_nama']) ?></th>
                                <?php endforeach; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php for ($i = 0; $i < $jumlahKriteria; $i++): ?>
                                <tr>
                                    <th><?= htmlspecialchars($kriteria[$i]['kriteria_nama']) ?></th>
                                    <?php for ($j = 0; $j < $jumlahKriteria; $j++): ?>
                                        <td>
                                            <?php if ($i == $j): ?>
                                                1
                                            <?php else: ?>
                                                <input type="number" id="matrix_<?= $i ?>_<?= $j ?>" name="matrix_<?= $i ?>_<?= $j ?>" min="0.0001" max="9" step="0.0001" onchange="updateMatrix(<?= $i ?>, <?= $j ?>, this.value)" value="<?= isset($matrix[$i][$j]) ? number_format($matrix[$i][$j], 3) : '' ?>" required>
                                            <?php endif; ?>
                                        </td>
                                    <?php endfor; ?>
                                </tr>
                            <?php endfor; ?>
                        </tbody>
                    </table>
                </div>
                <div class="text-center mt-3">
                    <button type="submit" class="btn btn-primary">Hitung</button>
                    <button type="button" class="btn btn-secondary ml-2" onclick="resetMatrix()">Reset Matrix</button>
                </div>
            </form>

            <?php if ($weights !== null && $CR !== null): ?>
            <div class="mt-5">
                <?php
// Ambil data kriteria dari database
$resultKriteria = $conn->query("SELECT kriteria_nama, kriteria_bobot FROM ta_kriteria");
?>

<?php if ($resultKriteria->num_rows > 0): ?>
    <div class="mt-5">
    <p class="text-left fw-bold" style="color: #0d47a1;">Hasil Perhitungan Bobot Kriteria</p>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Kriteria</th>
                    <th>Bobot</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($kriteria = $resultKriteria->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($kriteria['kriteria_nama']) ?></td>
                        <td><?= number_format($kriteria['kriteria_bobot'], 3) ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
<?php else: ?>
    <div class="mt-5">
        <h2>Tidak ada data kriteria yang tersedia.</h2>
    </div>
<?php endif; ?>

                <p><strong>Rasio Konsistensi (CR):</strong> <?= number_format($CR, 3) ?></p>
                <?php if ($CR > 0.1): ?>
                    <div class="alert alert-warning" role="alert">
                    Rasio Konsistensi (CR) lebih dari 0.1. Matriks perbandingan tidak konsisten. Perbaiki matriks.
                    </div>
                <?php else: ?>
                    <div class="text-center mt-4">
                        <form method="post" action="hitungBobotKriteriaFuzzy.php">
                            <button type="submit" class="btn btn-success">Lanjutkan ke Perhitungan Fuzzy</button>
                        </form>
                    </div>
                <?php endif; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>
                </hr>

<script src="../path/to/bootstrap.bundle.min.js"></script>
<script>
    function updateMatrix(row, col, value) {
        const roundedValue = Math.round(value * 1000) / 1000;
        const inverseValue = Math.round((1 / roundedValue) * 1000) / 1000;
        const targetInput = document.getElementById(`matrix_${col}_${row}`);
        targetInput.value = inverseValue.toFixed(3);
    }

    function resetMatrix() {
        const inputs = document.querySelectorAll('input[id^="matrix_"]');
        inputs.forEach(input => {
            input.value = ''; // Reset value to empty
        });
    }
</script>

<?php include '../blade/footer.php'; ?>

