<?php
// koneksi
include '../tools/connection.php';

// Cek status izin akses untuk tombol
$permission = $conn->query("SELECT is_allowed FROM permissions WHERE setting_name = 'access_kriteria_button'");
$access_allowed = $permission->fetch_assoc()['is_allowed'];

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
                        Data Kriteria
                    </p>                    
                    <hr>
                    <!-- tabel disini -->
                    <div class="row">
                        <div class="col-1"></div>
                        <div class="col-10">
                            <!-- button trigger modal tambah -->
                             <!-- Button trigger modal tambah -->
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end mb-1">
                                <?php if ($access_allowed): ?>
                                    <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalAdd">
                                        Add
                                    </button>
                                <?php endif; ?>
                            </div>

                            <table class="table table-striped table-bordered">
                                <thead>
                                    <tr class="table-info">
                                        <th>No</th>
                                        <th>Nama Kriteria</th>
                                        <th>Kode Kriteria</th>
                                        <th>Kategori Kriteria</th>
                                        <th>Bobot Kriteria</th>
                                        <?php if ($access_allowed): ?>
                                            <th>Aksi</th>
                                        <?php endif; ?>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $data = $conn->query("SELECT * FROM ta_kriteria");
                                    $no = 1;
                                    while ($kriteria = $data->fetch_assoc()) { ?>
                                        <tr>
                                            <td><?= $no++; ?></td>
                                            <td><?= $kriteria['kriteria_nama'] ?></td>
                                            <td><?= $kriteria['kriteria_kode'] ?></td>
                                            <td><?= $kriteria['kriteria_kategori'] ?></td>
                                            <td><?= $kriteria['kriteria_bobot'] ?></td>
                                            <?php if ($access_allowed): ?>
                                                <td>
                                                    <a href="#" class="btn btn-outline-warning" data-bs-toggle="modal" data-bs-target="#modalEdit<?= $kriteria['kriteria_id'] ?>">Edit</a>
                                                    <a href="kriteriaDelete.php?id=<?= $kriteria['kriteria_id']; ?>" class="btn btn-outline-danger" onclick="return confirm('Hapus data ini ?')">Delete</a>
                                                </td>
                                            <?php endif; ?>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>

                            <!-- button hitung bobot kriteria, tampilkan jika akses diizinkan -->
                            <?php if ($access_allowed): ?>
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-3">
                                <a href="/FAHPWebsiteSPKPembangunanDaerahNew/perhitunganKriteria/hitungBobotKriteriaView.php" class="btn btn-outline-success">Hitung Bobot Kriteria</a>
                            </div>
                            <?php endif; ?>
                        </div>
                        <div class="col-1"></div>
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
                <h1 class="modal-title fs-5" id="exampleModalLabel">Tambah Data Kriteria</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <!-- Form disini -->
                <form method="post" action="kriteriaAdd.php">
                    <div class="row mb-3">
                        <label for="kriKode" class="col-sm-2 col-form-label">Kode</label>
                        <div class="col-sm-10">
                            <!-- buat kode kriteria -->
                            <?php
                            $data = $conn->query("SELECT * FROM ta_kriteria ORDER BY kriteria_id DESC LIMIT 1");
                            $total_row = mysqli_num_rows($data);
                            if ($total_row == 0) { ?>
                                <input type="text" class="form-control" id="kriKode" name="kriKode" value="<?= 'C01' ?>" required>
                            <?php } ?>

                            <?php while ($kriteria = $data->fetch_assoc()) { ?>
                                <?php
                                $row_terakhir = $kriteria['kriteria_id'];
                                if ($row_terakhir < 9) { ?>
                                    <input type="text" class="form-control" id="kriKode" name="kriKode" value="<?= 'C0' . ((int)$kriteria['kriteria_id'] + 1); ?>" required>
                                <?php } elseif ($row_terakhir >= 9) { ?>
                                    <input type="text" class="form-control" id="kriKode" name="kriKode" value="<?= 'C' . ((int)$kriteria['kriteria_id'] + 1); ?>" required>
                            <?php }
                            } ?>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label for="kriNama" class="col-sm-2 col-form-label">Nama</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" id="kriNama" name="kriNama" required>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label for="kriKategori" class="col-sm-2 col-form-label">Kategori</label>
                        <div class="col-sm-10">
                            <select class="form-select" name="kriKategori" required>
                                <option selected value="">Choose...</option>
                                <option value="benefit">Benefit</option>
                                <option value="cost">Cost</option>
                            </select>
                        </div>
                    </div>
                    <!-- Removed Bobot input -->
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
$data = $conn->query("SELECT * FROM ta_kriteria ORDER BY kriteria_id");
while ($kriteria = mysqli_fetch_array($data)) { ?>
    <div class="modal fade" id="modalEdit<?= $kriteria['kriteria_id'] ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Edit Data Kriteria</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <!-- Form disini -->
                    <form method="post" action="kriteriaEdit.php">
                        <!-- input id -->
                        <input type="hidden" class="form-control" id="kriId" name="kriId" value="<?= $kriteria['kriteria_id'] ?>">
                        <div class="row mb-3">
                            <label for="kriKode" class="col-sm-2 col-form-label">Kode</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control" id="kriKode" name="kriKode" value="<?= $kriteria['kriteria_kode'] ?>" readonly>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="kriNama" class="col-sm-2 col-form-label">Nama</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control" id="kriNama" name="kriNama" required value="<?= $kriteria['kriteria_nama'] ?>">
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="kriKategori" class="col-sm-2 col-form-label">Kategori</label>
                            <div class="col-sm-10">
                                <select class="form-select d-inline" name="kriKategori" required>
                                    <option value="benefit" <?= $kriteria['kriteria_kategori'] == 'benefit' ? 'selected' : '' ?>>Benefit</option>
                                    <option value="cost" <?= $kriteria['kriteria_kategori'] == 'cost' ? 'selected' : '' ?>>Cost</option>
                                </select>
                            </div>
                        </div>
                        <!-- Removed Bobot input -->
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
