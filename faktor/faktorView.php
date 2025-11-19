<?php
// koneksi
include '../tools/connection.php';
// header
include '../blade/header.php';
?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<div class="container">
    <div class="card">
            <!-- judul sistem -->
            <?php include '../blade/namaProgram.php'; ?>
        <!-- nav -->
        <?php include '../blade/nav.php' ?>
        <!-- body -->
        <div class="card-body">
            <div class="row">
                <div class="col-lg-1"></div>
                <div>
                    <p class="text-left fw-bold" style="font-size: 20px; background-color: #e3f2fd; padding: 10px 40px; width: 100%; display: block; text-align: center;">
                        Data Nilai Faktor
                    </p>
                    <hr>

                    <!-- Year Filter Form -->
                    <form method="GET" action="">
                        <div class="row mb-3">
                            <div class="col-md-2">
                                <label for="year" class="form-label">Filter by Year:</label>
                                <select name="year" id="year" class="form-select" onchange="this.form.submit()">
                                    <option value="">Pilih Tahun</option>
                                    <?php
                                    $tahunData = $conn->query("SELECT * FROM ta_tahun ORDER BY tahun_id");
                                    while ($tahun = $tahunData->fetch_assoc()) {
                                        $selected = (isset($_GET['year']) && $_GET['year'] == $tahun['tahun_id']) ? "selected" : "";
                                        echo "<option value='" . $tahun['tahun_id'] . "' " . $selected . ">" . $tahun['tahun_nama'] . "</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                    </form>



                    <!-- tabel disini -->
                    <div class="row">
                        <div class="col">
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end mb-1">
                                <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalAdd">
                                    Add
                                </button>
                            </div>
                            <table class="table table-striped table-bordered">
                                
                                <thead>
                                    <tr class="table-info">
                                        <th rowspan="2">No</th>
                                        <th rowspan="2">Nama Alternatif</th>
                                        <!-- jumlah data kriteria -->
                                        <?php
                                        $data = $conn->query("SELECT * FROM ta_kriteria");
                                        $kriteriaRows = mysqli_num_rows($data);
                                        ?>
                                        <th colspan="<?= $kriteriaRows; ?>">Nama Kriteria</th>
                                        <th rowspan="2">Aksi</th>
                                    </tr>
                                    <tr class="table-info">
                                        <?php
                                        $data = $conn->query("SELECT * FROM ta_kriteria");
                                        while ($kriteria = $data->fetch_assoc()) { ?>
                                            <td><?= $kriteria['kriteria_nama']; ?></td>
                                        <?php } ?>
                                    </tr>
                                </thead>
                                <tbody>

                                    <?php
                                    $selectedYear = isset($_GET['year']) ? $_GET['year'] : '';
                                    $yearCondition = $selectedYear ? "WHERE tahun_id = '$selectedYear'" : '';

                                    $dataPerPage = 10;
                                    $currentPage = isset($_GET['page']) ? $_GET['page'] : 1;
                                    $start = ($currentPage - 1) * $dataPerPage;

                                    $data = $conn->query("SELECT * FROM ta_alternatif $yearCondition ORDER BY alternatif_kode LIMIT $start, $dataPerPage");

                                    $no = $start + 1;
                                    while ($alternatif = $data->fetch_assoc()) {
                                        ?>
                                        <tr>
                                            <td><?= $no++; ?></td>
                                            <td style="text-align: justify;"><?= $alternatif['alternatif_nama'] ?></td>
                                            <?php
                                            $alt_kode = $alternatif['alternatif_kode'];
                                            $sql = $conn->query("SELECT * FROM ta_faktor WHERE alternatif_kode='$alt_kode' ORDER BY kriteria_kode");
                                            while ($data_nilai = $sql->fetch_assoc()) { ?>
                                                <td><?= $data_nilai['nilai_faktor']; ?></td>
                                            <?php } ?>
                                            <td>
                                                <a href="" class="btn btn-outline-warning" data-bs-toggle="modal" data-bs-target="#modalEdit<?= $alternatif['alternatif_kode'] ?>">Edit</a>
                                                <a href="faktorDelete.php?id=<?= $alternatif['alternatif_kode']; ?>" class="btn btn-outline-danger" onclick="return confirm('Hapus data ini?')">Delete</a>
                                            </td>
                                        </tr>
                                    <?php
                                    }
                                    ?>
                                </tbody>
                            </table>


                            <!-- Pagination -->
                            <ul class="pagination justify-content-center">
                                <?php
                                $totalData = $conn->query("SELECT COUNT(*) AS total FROM ta_alternatif $yearCondition")->fetch_assoc()['total'];
                                $totalPage = ceil($totalData / $dataPerPage);
                                
                                $maxVisiblePages = 3;
                                $startPage = max($currentPage - floor($maxVisiblePages / 2), 1);
                                $endPage = min($startPage + $maxVisiblePages - 1, $totalPage);

                                if ($currentPage > 1) {
                                    ?>
                                    <li class="page-item"><a class="page-link" href="?page=<?= $currentPage - 1; ?>&year=<?= $selectedYear; ?>">&lt;</a></li>
                                    <?php
                                }

                                for ($i = $startPage; $i <= $endPage; $i++) {
                                    $active = $i == $currentPage ? "active" : "";
                                    ?>
                                    <li class="page-item <?= $active; ?>"><a class="page-link" href="?page=<?= $i; ?>&year=<?= $selectedYear; ?>"><?= $i; ?></a></li>
                                <?php
                                }

                                if ($currentPage < $totalPage) {
                                    ?>
                                    <li class="page-item"><a class="page-link" href="?page=<?= $currentPage + 1; ?>&year=<?= $selectedYear; ?>">&gt;</a></li>
                                    <?php
                                }
                                ?>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-lg-1"></div>
            </div>
        </div>
    </div>
</div>



<!-- Modal Add -->
<div class="modal fade" id="modalAdd" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">Tambah Data Nilai Faktor</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <!-- Form disini -->
                <form method="post" action="faktorAdd.php">
                    <div class="row mb-3">
                        <label for="altKode" class="col-sm-3 col-form-label">Alternatif</label>
                        <div class="col-sm-9">
                            <select class="form-select" name="altKode">
                                <option selected>Pilih Alternatif...</option>
                                <?php
                                $data = $conn->query("SELECT * FROM ta_alternatif");
                                while ($alternatif = $data->fetch_assoc()) { ?>
                                    <option value="<?= $alternatif['alternatif_kode']; ?>"><?= $alternatif['alternatif_nama'] . ' (' . $alternatif['alternatif_kode'] . ')'; ?></option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label class="col text-center">Isi Nilai Faktor Dibawah Ini !!</label>
                    </div>

                    <?php
                    $data = $conn->query("SELECT * FROM ta_kriteria");
                    while ($kriteria = $data->fetch_assoc()) { ?>
                        <div class="row mb-3">
                            <label for="nilaiFaktor" class="col-sm-3 col-form-label"><?= $kriteria['kriteria_kode'] . ' - ' . $kriteria['kriteria_nama']; ?></label>

                            <div class="col-sm-9">
                                <input type="hidden" name="kriKode[]" value="<?= $kriteria['kriteria_kode']; ?>">
                                <select class="form-select" name="nilaiFaktor[]">
                                    <option selected>Choose...</option>
                                    <?php
                                    $kri_kode = $kriteria['kriteria_kode'];
                                    $sql = $conn->query("SELECT * FROM ta_skalakriteria WHERE kriteria_kode='$kri_kode' ORDER BY kriteria_kode");
                                    while ($skalakriteria = $sql->fetch_assoc()) {
                                    ?>
                                        <option value="<?= $skalakriteria['skalakriteria_bobot']; ?>"><?= $skalakriteria['skalakriteria_keterangan'] . ' (bobot : ' . $skalakriteria['skalakriteria_bobot'] . ')'; ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>
                    <?php } ?>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <button type="submit" class="btn btn-outline-primary" name="save">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal Edit -->
<?php
$data = $conn->query("SELECT * FROM ta_alternatif ORDER by alternatif_kode");
while ($alternatif = mysqli_fetch_array($data)) { ?>
    <div class="modal fade" id="modalEdit<?= $alternatif['alternatif_kode']; ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Edit Nilai - <?= $alternatif['alternatif_nama']; ?></h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <!-- Form disini -->
                    <form method="post" action="faktorEdit.php">


                        <?php
                        $alt_kode = $alternatif['alternatif_kode'];
                        $sql = $conn->query("SELECT * FROM ta_faktor WHERE alternatif_kode='$alt_kode'");
                        while ($data_nilai = $sql->fetch_assoc()) { ?>
                            <div class="row mb-3">
                                <input type="hidden" id="nilaiId" name="nilaiId[]" value="<?= $data_nilai['nilai_id']; ?>">
                                <input type="hidden" id="altKode" name="altKode[]" value="<?= $data_nilai['alternatif_kode']; ?>">
                                <input type="hidden" id="kriKode" name="kriKode[]" value="<?= $data_nilai['kriteria_kode']; ?>">

                                <?php
                                $kri_kode = $data_nilai['kriteria_kode'];
                                $sqli = $conn->query("SELECT * FROM ta_kriteria WHERE kriteria_kode='$kri_kode'");
                                while ($data_kriteria = $sqli->fetch_assoc()) {
                                ?>
                                    <label for="kriNama" class="col-sm-3 col-form-label"><?= $data_kriteria['kriteria_kode'] . ' - ' . $data_kriteria['kriteria_nama']; ?></label>
                                    <div class="col-sm-9">
                                        <select class="form-select" name="nilaiFaktor[]">
                                            <?php
                                            $data_skalakriteria = $conn->query("SELECT * FROM ta_skalakriteria WHERE kriteria_kode='$kri_kode' ORDER BY kriteria_kode");
                                            while ($skalakriteria = $data_skalakriteria->fetch_assoc()) {
                                            ?>
                                                <option value="<?= $skalakriteria['skalakriteria_bobot']; ?>" <?php if ($skalakriteria['skalakriteria_bobot'] == $data_nilai['nilai_faktor']) {
                                                                                                                echo 'selected';
                                                                                                            } ?>><?= $skalakriteria['skalakriteria_keterangan'] . ' (bobot : ' . $skalakriteria['skalakriteria_bobot'] . ')'; ?></option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                <?php } ?>
                            </div>
                        <?php } ?>


                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <button type="submit" class="btn btn-outline-warning" name="update">Update</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
<?php } ?>

<!-- footer -->
<?php include '../blade/footer.php' ?>