<?php
session_start(); // Memulai sesi sebelum menggunakan $_SESSION
include '../blade/header.php';
?>

<div class="container">
    <div class="card">
        <div>
            <!-- judul sistem -->
            <?php include '../blade/namaProgram.php'; ?>
        </div>

        <!-- nav -->
        <?php if (isset($_SESSION["login_user"])): ?>
            <?php include '../blade/nav.php'; ?>
        <?php endif; ?>

        <!-- body -->
        <div>
            <div class="row">
                <div class="col-lg-1"></div>
                <div">
                    <!-- Row to align title and image side by side with photo on the right -->
                    <div class="row align-items-center">
                        <div class="col-lg-6">
                            <!-- Judul besar dengan margin top untuk jarak kebawah -->
                            <p class="text-start fw-bold fs-3 mt-4 ms-5">Sistem Pendukung Keputusan Prioritas Pembangunan Desa Rengel</p>
                            <!-- Deskripsi lebih kecil dan rata kiri -->
                            <p id="shortDesc" class="fs-6 text-start ms-5 mb-0 ">
                                Sistem Prioritas Pembangunan Desa Rengel adalah sistem yang dirancang untuk membantu menentukan prioritas pembangunan Desa Rengel
                            </p>

                            <!-- Long description hidden by default, not centered, with animation -->
                            <p id="longDesc" class="fs-6 text-start ms-5 mt-0 text-justify" style="display: none; opacity: 0; transition: opacity 0.5s; text-align: justify">
                                Dimana dengan mempertimbangkan berbagai kriteria yang relevan. Aplikasi ini bertujuan untuk mendukung pengambilan keputusan yang lebih baik dalam merencanakan dan melaksanakan proyek pembangunan yang bermanfaat bagi suatu daerah.
                                Kriteria yang digunakan untuk menentukan prioritas pembangunan meliputi anggaran, perencanaan jangka menengah, tingkat urgensi, tingkat manfaat, dan kesesuaian regulasi. Dengan menggunakan aplikasi ini, diharapkan pengambilan keputusan menjadi lebih transparan dan berbasis data.
                            </p>
                            <!-- Move the button after the long description -->
                            <a href="javascript:void(0);" id="moreBtn" class="btn btn-outline-info mt-3 ms-5" onclick="showMore()">More</a>
                        </div>
                        <div class="col-lg-6 text-center mt-4">
                            <img src="../img/development.png" alt="Pembangunan Daerah" style="max-width: 80%;">
                        </div>
                    </div>
                    <hr>
                    <!-- pengantar -->
                    <!-- Tambahkan margin top untuk jarak dengan kriteria -->
                    <h3 class="text-center fw-bold mb-4 mt-5">Kriteria</h3>
                        <div class="container">
                            <div class="row justify-content-center text-center animate__animated animate__fadeInUp">
                                <div class="col-lg-4 col-md-6 mb-5">  
                                    <div class="d-flex flex-column align-items-center p-4 bg-light border rounded shadow-sm">
                                        <img src="../img/budget.png" class="img-fluid mb-2" alt="Anggaran" style="max-width: 80px;">
                                        <p class="fw-bold text-center">Anggaran</p>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 mb-5">  
                                    <div class="d-flex flex-column align-items-center p-4 bg-light border rounded shadow-sm">
                                        <img src="../img/planning.png" class="img-fluid mb-2" alt="Perencanaan" style="max-width: 80px;">
                                        <p class="fw-bold text-center">Rencana Jangka Menengah</p>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 mb-5">  
                                    <div class="d-flex flex-column align-items-center p-4 bg-light border rounded shadow-sm">
                                        <img src="../img/urgensi.png" class="img-fluid mb-2" alt="Urgensi" style="max-width: 80px;">
                                        <p class="fw-bold text-center">Tingkat Urgensi</p>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 mb-5">  
                                    <div class="d-flex flex-column align-items-center p-4 bg-light border rounded shadow-sm">
                                        <img src="../img/benefit.png" class="img-fluid mb-2" alt="Tingkat Manfaat" style="max-width: 80px;">
                                        <p class="fw-bold text-center">Manfaat</p>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 mb-5">  
                                    <div class="d-flex flex-column align-items-center p-4 bg-light border rounded shadow-sm">
                                        <img src="../img/regulasi.png" class="img-fluid mb-2" alt="Kesesuaian regulasi" style="max-width: 80px;">
                                        <p class="fw-bold text-center">Kesesuaian regulasi</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                </div>
                <div class="col-lg-1"></div>
            </div>
        </div>
    </div>
</div>

<!-- footer -->
<?php include '../blade/footer.php'; ?>

<!-- Script for showing more text with fade animation -->
<script>
function showMore() {
    var longDesc = document.getElementById("longDesc");
    var moreBtn = document.getElementById("moreBtn");
    
    if (longDesc.style.display === "none") {
        longDesc.style.display = "block";
        setTimeout(function() {
            longDesc.style.opacity = "1"; // Fade in
        }, 10);
        moreBtn.innerHTML = "Less";
        moreBtn.scrollIntoView({behavior: "smooth"}); // Scroll to button after expansion
    } else {
        longDesc.style.opacity = "0"; // Fade out
        setTimeout(function() {
            longDesc.style.display = "none";
        }, 500);
        moreBtn.innerHTML = "More";
    }
}
</script>

<!-- Tambahkan animasi fade in untuk kriteria menggunakan animate.css -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
