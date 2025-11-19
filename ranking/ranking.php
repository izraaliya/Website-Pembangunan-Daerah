<?php
// Koneksi dan header
include '../tools/connection.php';
include '../blade/header.php';

// Mendapatkan daftar tahun dari database untuk dropdown
function getTahun($conn) {
    $query = $conn->query("SELECT * FROM ta_tahun ORDER BY tahun_id");
    $tahun = [];
    while ($row = $query->fetch_assoc()) {
        $tahun[] = $row;
    }
    return $tahun;
}

// Mendapatkan data kriteria dari database
function getKriteria($conn) {
    $query = $conn->query("SELECT * FROM ta_kriteria");
    $kriteria = [];
    while ($row = $query->fetch_assoc()) {
        $kriteria[] = $row;
    }
    return $kriteria;
}

// Mendapatkan data alternatif dari database berdasarkan tahun
function getAlternatif($conn, $tahunKode) {
    $stmt = $conn->prepare("SELECT * FROM ta_alternatif WHERE tahun_id = ? ORDER BY alternatif_kode");
    $stmt->bind_param("s", $tahunKode); // Mengikat nilai $tahunKode (tahun 2025) ke query
    $stmt->execute(); // Mengeksekusi query untuk mencari data tahun 2025
    $result = $stmt->get_result(); // Mendapatkan hasil query yang sudah dijalankan
    $alternatif = [];// Array untuk menyimpan hasil
    while ($row = $result->fetch_assoc()) { // Mengambil satu baris data
        $alternatif[] = $row; // Menambahkan baris ke array alternatif
    }
    $stmt->close();
    return $alternatif;
}

// Mendapatkan data faktor dari database berdasarkan kode alternatif
function getFaktor($conn, $alternatifKode) {
    $stmt = $conn->prepare("SELECT * FROM ta_faktor WHERE alternatif_kode = ? ORDER BY kriteria_kode");
    $stmt->bind_param("s", $alternatifKode);
    $stmt->execute();
    $result = $stmt->get_result();
    $faktor = [];
    while ($row = $result->fetch_assoc()) {
        $faktor[] = $row;
    }
    $stmt->close();
    return $faktor;
}

// Menghitung nilai vektor Si untuk setiap alternatif
function hitungVektorSi($conn, $alternatif, $kriteria) {
    $vectorSi = [];
    foreach ($alternatif as $alt) {
        $totalNilaiVektor = 1; // Menginisialisasi total nilai vektor dengan 1, karena nanti akan dilakukan perkalian
        $faktor = getFaktor($conn, $alt['alternatif_kode']);
        foreach ($faktor as $index => $dataFaktor) {
            $bobot = $kriteria[$index]['kriteria_bobot']; // Gunakan langsung bobot kriteria
            $nilaiFaktor = $dataFaktor['nilai_faktor'];
            $kategori = $kriteria[$index]['kriteria_kategori'];
            // Menghitung nilai vektor berdasarkan kategori
            if ($kategori == "benefit") {
                $nilaiVektor = pow($nilaiFaktor, $bobot); // Pangkat
            } else { // cost
                $nilaiVektor = pow($nilaiFaktor, -$bobot);
            }
            // Mengalikan nilai vektor untuk faktor ini ke total nilai vektor alternatif

            $totalNilaiVektor *= $nilaiVektor;
        }
        // Menambahkan hasil perhitungan nilai vektor Si untuk alternatif ini ke dalam array
        $vectorSi[] = [
            'alternatif' => $alt,
            'nilai_si' => $totalNilaiVektor
        ];
    }
    return $vectorSi;
}

// Menghitung nilai vektor Vi untuk setiap alternatif
function hitungVektorVi($vectorSi) {
    $totalSi = array_sum(array_column($vectorSi, 'nilai_si'));
    foreach ($vectorSi as &$si) {
        // Menghitung nilai vektor Vi untuk setiap alternatif
        // Nilai Vi dihitung dengan membagi nilai Si alternatif dengan total nilai Si
        $si['nilai_vi'] = $si['nilai_si'] / $totalSi;
    }
    return $vectorSi;
}

// Memproses pemilihan tahun
$tahunDipilih = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tahun'])) {
    $tahunDipilih = $_POST['tahun'];
}

// Mendapatkan daftar tahun untuk dropdown
$daftarTahun = getTahun($conn);

// Jika tahun dipilih, lakukan perhitungan ranking
if ($tahunDipilih) {
    // Mendapatkan data kriteria dan alternatif berdasarkan tahun
    $kriteria = getKriteria($conn);
    $alternatif = getAlternatif($conn, $tahunDipilih);
    
    // Menghitung vektor Si dan Vi
    $vectorSi = hitungVektorSi($conn, $alternatif, $kriteria);
    $vectorVi = hitungVektorVi($vectorSi);
    
    // Menyimpan hasil ranking ke dalam tabel ta_rangking (opsional)
    /*
    foreach ($vectorVi as $rank => $vi) {
        $alternatifId = $vi['alternatif']['alternatif_id'];
        $nilaiWP = $vi['nilai_vi'];
        $keputusan = ($rank < 3) ? 'Direkomendasikan' : 'Tidak Direkomendasikan';
        
        // Insert atau update ke ta_rangking
        $stmt = $conn->prepare("INSERT INTO ta_rangking (rangking, alternatif_id, deskripsi, nilai_wp, keputusan) VALUES (?, ?, ?, ?, ?)
                                ON DUPLICATE KEY UPDATE deskripsi = VALUES(deskripsi), nilai_wp = VALUES(nilai_wp), keputusan = VALUES(keputusan)");
        $stmt->bind_param("iisds", $rank + 1, $alternatifId, $vi['alternatif']['alternatif_deskripsi'], $nilaiWP, $keputusan);
        $stmt->execute();
        $stmt->close();
    }
    */
} else {
    // Jika belum memilih tahun, inisialisasi variabel kosong
    $kriteria = [];
    $alternatif = [];
    $vectorSi = [];
    $vectorVi = [];
}
?>


<div class="container">
  <div class="card">
        <?php include '../blade/namaProgram.php'; ?>
    <?php include '../blade/nav.php' ?>

    <div class="card-body">
        <div class="row">
            <div class="col-lg-1"></div>
            <div class="col-lg-10">
                <p class="text-left fw-bold" style="font-size: 20px; background-color: #e3f2fd; padding: 10px 40px; width: 100%; display: block; text-align: center;">
                Hasil Akhir dan Perangkingan
                </p>
                <hr>

                <!-- Form Pemilihan Tahun -->
                <div class="row mt-3">
                    <div class="col-12">
                        <form method="POST" action="">
                            <div class="form-group">
                                <label for="tahun">Pilih Tahun:</label>
                                <select name="tahun" id="tahun" class="form-control" required>
                                    <option value="" disabled selected>-- Pilih Tahun --</option>
                                    <?php foreach ($daftarTahun as $tahun) : ?>
                                        <option value="<?= htmlspecialchars($tahun['tahun_id']) ?>" <?= ($tahunDipilih == $tahun['tahun_id']) ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($tahun['tahun_nama']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary mt-2">Proses</button>
                        </form>
                    </div>
                </div>

                <?php if ($tahunDipilih): ?>
                    <hr>

                    <!-- Tabel Kriteria -->
                    <div class="row mt-3">
                        <div class="col-1"></div>
                        <div class="col-10">
                            <p class="text-center fw-bold">Tabel Kriteria</p>
                            <table class="table table-striped table-bordered">
                                <thead>
                                    <tr class="table-info">
                                        <th>No</th>
                                        <th>Nama Kriteria</th>
                                        <th>Kode Kriteria</th>
                                        <th>Kategori Kriteria</th>
                                        <th>Bobot Awal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($kriteria as $index => $k) : ?>
                                        <tr>
                                            <td><?= $index + 1 ?></td>
                                            <td><?= htmlspecialchars($k['kriteria_nama']) ?></td>
                                            <td><?= htmlspecialchars($k['kriteria_kode']) ?></td>
                                            <td><?= htmlspecialchars($k['kriteria_kategori']) ?></td>
                                            <td><?= htmlspecialchars($k['kriteria_bobot']) ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <div class="col-1"></div>
                    </div>

                    <!-- Tabel Nilai Vector Si -->
                    <div class="row mt-3">
                        <div class="col">
                            <p class="text-center fw-bold">Tabel Nilai Vector Si</p>
                            <table class="table table-striped table-bordered">
                                <thead>
                                    <tr class="table-info">
                                        <th>No</th>
                                        <th>Nama Alternatif</th>
                                        <th>Nilai Vektor Si</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($vectorSi as $index => $si) : ?>
                                        <tr>
                                            <td><?= $index + 1 ?></td>
                                            <td style="text-align: left;"><?= htmlspecialchars($si['alternatif']['alternatif_nama']) ?></td>
                                            <td><?= number_format($si['nilai_si'], 4) ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Tabel Nilai Vector Vi -->
                    <div class="row mt-3">
                        <div class="col-1"></div>
                        <div class="col-10">
                            <p class="text-center fw-bold">Tabel Nilai Vector Vi</p>
                            <table class="table table-striped table-bordered">
                                <thead>
                                    <tr class="table-info">
                                        <th>No</th>
                                        <th>Nama Alternatif</th>
                                        <th>Nilai Vektor Si</th>
                                        <th>Nilai Vektor Vi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($vectorVi as $index => $vi) : ?>
                                        <tr>
                                            <td><?= $index + 1 ?></td>
                                            <td style="text-align: left;"><?= htmlspecialchars($vi['alternatif']['alternatif_nama']) ?></td>
                                            <td><?= number_format($vi['nilai_si'], 4) ?></td>
                                            <td><?= number_format($vi['nilai_vi'], 4) ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <div class="col-1"></div>
                    </div>

                    <!-- Tabel Ranking -->
                    <!-- Tabel Ranking -->
                    <div class="row mt-3">
                        <div class="col-1"></div>
                        <div class="col-10">
                            <p class="text-center fw-bold">Tabel Ranking 20 Prioritas Pembangunan</p>
                            <table class="table table-striped table-bordered">
                                <thead>
                                    <tr class="table-warning">
                                        <th>Ranking</th>
                                        <th>Kode Alternatif</th>
                                        <th>Nama Alternatif</th>
                                        <th>Deskripsi Alternatif</th>
                                        <th>Nilai WP</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    // Mengurutkan alternatif berdasarkan nilai Vi
                                    usort($vectorVi, function($a, $b) {
                                        return $b['nilai_vi'] <=> $a['nilai_vi'];
                                    });

                                    // Membatasi hasil hanya 20 nilai tertinggi
                                    $vectorVi = array_slice($vectorVi, 0, 20);

                                    // Debugging (opsional, hapus ini di produksi)
                                    // echo '<pre>'; print_r($vectorVi); echo '</pre>';

                                    foreach ($vectorVi as $rank => $vi) : ?>
                                        <tr>
                                            <td><?= $rank + 1 ?></td>
                                            <td><?= htmlspecialchars($vi['alternatif']['alternatif_kode']) ?></td>
                                            <td style="text-align: left;"><?= htmlspecialchars($vi['alternatif']['alternatif_nama']) ?></td>
                                            <td style="text-align: left;"><?= htmlspecialchars($vi['alternatif']['alternatif_deskripsi']) ?></td>
                                            <td><?= number_format($vi['nilai_vi'], 4) ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <div class="col-1"></div>
                    </div>

                    
                <?php endif; ?>
            </div>
            <div class="col-lg-1"></div>
        </div>
    </div>
  </div>
</div>


