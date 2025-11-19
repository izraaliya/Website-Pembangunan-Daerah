<?php
// Koneksi ke database
include '../tools/connection.php';
// Header halaman
include '../blade/header.php';
?>

<div class="container">
    <div class="card">
        <div class="card">
            <!-- Judul Sistem -->
            <?php include '../blade/namaProgram.php'; ?>
        </div>
        <!-- Navigasi -->
        <?php include '../blade/nav.php' ?>
        <!-- Isi Halaman -->
        <div class="card-body">
            <div class="row">
                <div class="col-lg-1"></div>
                <div>
                    <!-- Judul Halaman -->
                    <p class="text-left fw-bold" style="font-size: 20px; background-color: #e3f2fd; padding: 10px 40px; width: 100%; display: block; text-align: center;">
                        Data Tahun
                    </p>
                    <hr>
                    <!-- Tabel Data Tahun -->
                    <div class="row">
                        <div class="col-1"></div>
                        <div class="col-10">
                            <!-- Tombol Tambah Data -->
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end mb-1">
                                <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalAdd">
                                    Tambah Tahun
                                </button>
                            </div>
                            <table class="table table-striped table-bordered">
                                <thead>
                                    <tr class="table-info">
                                        <th>No</th>
                                        <th>Nama Tahun</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $data = $conn->query("SELECT * FROM ta_tahun");
                                    $no = 1;
                                    while ($tahun = $data->fetch_assoc()) { ?>
                                        <tr>
                                            <td><?= $no++; ?></td>
                                            <td><?= $tahun['tahun_nama'] ?></td>
                                            <td>
                                                <a href="#" class="btn btn-outline-warning" data-bs-toggle="modal" data-bs-target="#modalEdit<?= $tahun['tahun_id'] ?>">Edit</a>
                                                <a href="tahunDelete.php?id=<?= $tahun['tahun_id']; ?>" class="btn btn-outline-danger" onclick="return confirm('Hapus data ini?')">Hapus</a>
                                            </td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                        <div class="col-1"></div>
                    </div>
                </div>
                <div class="col-lg-1"></div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah Data Tahun -->
<div class="modal fade" id="modalAdd" tabindex="-1" aria-labelledby="modalAddLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalAddLabel">Tambah Data Tahun</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <!-- Form Tambah Data Tahun -->
                <form method="post" action="tahunAdd.php">
                    <div class="row mb-3">
                        <label for="tahunNama" class="col-sm-3 col-form-label">Tahun</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control" id="tahunNama" name="tahunNama" required>
                        </div>
                    </div>
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <button type="submit" class="btn btn-outline-primary" name="save">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal Edit Data Tahun -->
<?php
$data = $conn->query("SELECT * FROM ta_tahun ORDER BY tahun_id");
while ($tahun = $data->fetch_assoc()) { ?>
    <div class="modal fade" id="modalEdit<?= $tahun['tahun_id'] ?>" tabindex="-1" aria-labelledby="modalEditLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalEditLabel">Edit Data Tahun</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <!-- Form Edit Data Tahun -->
                    <form method="post" action="tahunEdit.php">
                        <input type="hidden" name="tahunId" value="<?= $tahun['tahun_id'] ?>">
                        <div class="row mb-3">
                            <label for="tahunNama" class="col-sm-3 col-form-label">Nama Tahun</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" id="tahunNama" name="tahunNama" value="<?= $tahun['tahun_nama'] ?>" required>
                            </div>
                        </div>
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <button type="submit" class="btn btn-outline-warning" name="update">Perbarui</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
<?php } ?>

<!-- Footer -->
<?php include '../blade/footer.php'; ?>
