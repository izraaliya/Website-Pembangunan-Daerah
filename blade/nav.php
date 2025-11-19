<!-- between card-header and card-body -->
<div class="row mt-1">
    <div class="col-lg-1"></div>
    <div class="col-lg-14">
        <div class="card shadow">
            <nav class="navbar navbar-expand-lg">
                <div class="container-fluid">
                    <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
                        <div class="navbar-nav">
                            <!-- Home link at the beginning -->
                            <a class="nav-link" href="../home/home.php">Home</a>

                            <?php if (isset($_SESSION["login_user"])): ?>
                                <?php if ($_SESSION["user_role"] === 'kepala dusun' || $_SESSION["user_role"] === 'perangkat desa'): ?>
                                    <a class="nav-link" href="../ranking/ranking.php">Ranking</a>
                                <?php elseif ($_SESSION["user_role"] === 'admin'): ?>
                                    <a class="nav-link" href="../admin/userView.php">User</a>
                                    <a class="nav-link" href="../admin/buttonHitungKriteria.php">Akses Hitung Bobot Kriteria</a>
                                <?php elseif ($_SESSION["user_role"] === 'tim rkp'): ?>
                                    <!-- Menu umum untuk role lainnya -->
                                    <a class="nav-link" href="../alternatif/alternatifView.php">Alternatif</a>
                                    <a class="nav-link" href="../kriteria/kriteriaView.php">Kriteria</a>
                                    <a class="nav-link" href="../skalaKriteria/skalaKriteriaView.php">Skala Per Kriteria</a>
                                    <a class="nav-link" href="../faktor/faktorView.php">Faktor</a>
                                    <a class="nav-link" href="../tahun/tahunView.php">Tahun</a>
                                    <a class="nav-link" href="../ranking/ranking.php">Ranking</a>
                                <?php endif; ?>

                                <!-- Log Out link at the end -->
                                <a class="nav-link" href="../login/userLogout.php">Keluar</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </nav>
        </div>
    </div>
    <div class="col-lg-1"></div>
</div>
