<?php
// koneksi
include '../tools/connection.php';
// header
include '../blade/header.php';
?>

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
                    <!-- judul -->
                    <p class="text-left fw-bold" style="font-size: 20px; background-color: #e3f2fd; padding: 10px 40px; width: 100%; display: block; text-align: center;">
                    Data Skala Per Kriteria
                    </p>                    
                    <hr>
                    <!-- tabel disini -->
                    <div class="row">
                        <div class="col">
                            <!-- button trigger modal tambah -->
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end mb-1">
                                <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalAdd">
                                    Add
                                </button>
                            </div>
                            <table class="table table-striped table-bordered">
                                <thead>
                                    <tr class="table-info">
                                        <th>No</th>
                                        <th>Nama Kriteria</th>
                                        <th>Kode Skala Kriteria</th>
                                        <th>Keterangan Skala Kriteria</th>
                                        <th>Bobot Skala Kriteria</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $dataPerPage = 5;
                                    $data = $conn->query("SELECT * FROM ta_skalakriteria INNER JOIN ta_kriteria ON ta_skalakriteria.kriteria_kode = ta_kriteria.kriteria_kode");
                                    $totalData = $data->num_rows;
                                    $totalPage = ceil($totalData / $dataPerPage);

                                    $currentPage = isset($_GET['page']) ? $_GET['page'] : 1;
                                    $start = ($currentPage - 1) * $dataPerPage;

                                    $data = $conn->query("SELECT * FROM ta_skalakriteria INNER JOIN ta_kriteria ON ta_skalakriteria.kriteria_kode = ta_kriteria.kriteria_kode LIMIT $start, $dataPerPage");
                                    $no = $start + 1;
                                    while ($skalaKriteria = $data->fetch_assoc()) {
                                    ?>
                                        <tr>
                                            <td><?= $no++; ?></td>
                                            <td><?= $skalaKriteria['kriteria_nama']; ?></td>
                                            <td><?= $skalaKriteria['skalakriteria_kode'] ?></td>
                                            <td><?= $skalaKriteria['skalakriteria_keterangan'] ?></td>
                                            <td><?= $skalaKriteria['skalakriteria_bobot'] ?></td>
                                            <td>
                                                <a href="" class="btn btn-outline-warning" data-bs-toggle="modal" data-bs-target="#modalEdit<?= $skalaKriteria['skalakriteria_id'] ?>">Edit</a>
                                                <a href="skalaKriteriaDelete.php?id=<?= $skalaKriteria['skalakriteria_id']; ?>" class="btn btn-outline-danger" onclick="return confirm('Hapus data ini?')">Delete</a>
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
                                $maxVisiblePages = 3;
                                $startPage = max($currentPage - floor($maxVisiblePages / 2), 1);
                                $endPage = min($startPage + $maxVisiblePages - 1, $totalPage);

                                if ($currentPage > 1) {
                                    ?>
                                    <li class="page-item"><a class="page-link" href="?page=<?= $currentPage - 1; ?>">&lt;</a></li>
                                    <?php
                                }

                                for ($i = $startPage; $i <= $endPage; $i++) {
                                    $active = $i == $currentPage ? "active" : "";
                                    ?>
                                    <li class="page-item <?= $active; ?>"><a class="page-link" href="?page=<?= $i; ?>"><?= $i; ?></a></li>
                                <?php
                                }

                                if ($currentPage < $totalPage) {
                                    ?>
                                    <li class="page-item"><a class="page-link" href="?page=<?= $currentPage + 1; ?>">&gt;</a></li>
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

<!-- Modal ADD -->
<div class="modal fade" id="modalAdd" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">Tambah Data Skala Kriteria</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form method="post" action="skalaKriteriaAdd.php">
                    <div class="row mb-3">
                        <label for="skalaKode" class="col-sm-3 col-form-label">Kode</label>
                        <div class="col-sm-9">
                            <?php
                            $data = $conn->query("SELECT * FROM ta_skalakriteria ORDER BY skalakriteria_id DESC LIMIT 1");
                            $total_row = mysqli_num_rows($data);
                            if ($total_row == 0) { ?>
                                <input type="text" class="form-control" id="skalaKode" name="skalaKode" value="<?= 'S01' ?>" required>
                            <?php } ?>
                            <?php while ($skalaKriteria = $data->fetch_assoc()) { ?>
                                <?php
                                $row_terakhir = $skalaKriteria['skalakriteria_id'];
                                if ($row_terakhir < 9) { ?>
                                    <input type="text" class="form-control" id="skalaKode" name="skalaKode" value="<?= 'S0' . ((int)$skalaKriteria['skalakriteria_id'] + 1); ?>" required>
                                <?php } else { ?>
                                    <input type="text" class="form-control" id="skalaKode" name="skalaKode" value="<?= 'S' . ((int)$skalaKriteria['skalakriteria_id'] + 1); ?>" required>
                            <?php }
                            } ?>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label for="kriKode" class="col-sm-3 col-form-label">Kriteria</label>
                        <div class="col-sm-9">
                            <select class="form-select" name="kriKode" required>
                                <option selected>Pilih Kriteria...</option>
                                <?php
                                $data = $conn->query("SELECT * FROM ta_kriteria");
                                while ($kriteria = $data->fetch_assoc()) { ?>
                                    <option value="<?= $kriteria['kriteria_kode']; ?>"><?= $kriteria['kriteria_kode'] . ' - ' . $kriteria['kriteria_nama'] . ' (' . $kriteria['kriteria_kategori'] . ')'; ?></option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label for="skalaKeterangan" class="col-sm-3 col-form-label">Keterangan</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control" id="skalaKeterangan" name="skalaKeterangan" required>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label for="skalaBobot" class="col-sm-3 col-form-label">Bobot</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control" id="skalaBobot" name="skalaBobot" required>
                        </div>
                    </div>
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
$data = $conn->query("SELECT * FROM ta_skalakriteria ORDER by skalakriteria_id");
while ($skalakriteria = mysqli_fetch_array($data)) { ?>
    <div class="modal fade" id="modalEdit<?= $skalakriteria['skalakriteria_id'] ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Edit Data Skala-Kriteria</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <!-- Form disini -->
                    <form method="post" action="skalaKriteriaEdit.php">
                        <input type="hidden" class="form-control" id="skalaKriId" name="skalaKriId" value="<?= $skalakriteria['skalakriteria_id'] ?>">

                        <div class="row mb-3">
                            <label for="kriKode" class="col-sm-3 col-form-label">Kode</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" id="skalaKriKode" name="skalaKriKode" value="<?= $skalakriteria['skalakriteria_kode'] ?>">
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="kriKode" class="col-sm-3 col-form-label">Kriteria</label>
                            <div class="col-sm-9">
                                <select class="form-select d-inline" name="kriKode" id="kriKode">
                                    <?php
                                    $sql = $conn->query("SELECT * FROM ta_kriteria ORDER BY kriteria_kode");
                                    while ($kriteria = mysqli_fetch_array($sql)) { ?>
                                        <option value="<?= $kriteria['kriteria_kode']; ?>" <?php if ($kriteria['kriteria_kode'] == $skalakriteria['kriteria_kode']) {
                                                                                                echo 'selected';
                                                                                            } ?>><?= $kriteria['kriteria_kode'] . ' - ' . $kriteria['kriteria_nama'] . ' (' . $kriteria['kriteria_kategori'] . ')'; ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="skalaKriKeterangan" class="col-sm-3 col-form-label">Keterangan</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" id="skalaKriKeterangan" name="skalaKriKeterangan" value="<?= $skalakriteria['skalakriteria_keterangan'] ?>">
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="skalaKriBobot" class="col-sm-3 col-form-label">Bobot</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" id="skalaKriBobot" name="skalaKriBobot" value="<?= $skalakriteria['skalakriteria_bobot'] ?>">
                            </div>
                        </div>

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

<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.min.js"></script>



