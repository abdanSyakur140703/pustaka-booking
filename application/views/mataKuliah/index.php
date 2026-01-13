<main style="@media (min-width: 1200px) {
    .header~main, .header~#footer {
        margin-left: 300px;
    }
}">
    <!-- Begin Page Content -->
    
    <!-- Page Title -->
    <div class="page-title dark-background">
        <div class="container d-lg-flex justify-content-between align-items-center">
            <h1 class="mb-2 mb-lg-0">Materi</h1>
            <nav class="breadcrumbs">
                <ol>
                    <li>Home</li>
                    <li class="current">Materi</li>
                </ol>
            </nav>
        </div>
    </div>
    <!-- End Page Title -->

    <!-- Table for Materi Kuliah -->
    <div class="container mt-4">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Judul Materi</th>
                    <th>Deskripsi</th>
                    <th>Tanggal Upload</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($materi_kuliah as $materi): ?>
                <tr>
                    <td><?= htmlspecialchars($materi['judul_materi']); ?></td>
                    <td><?= htmlspecialchars($materi['deskripsi']); ?></td>
                    <td><?= date('d-m-Y', strtotime($materi['tanggal_upload'])); ?></td>
                    <td>
                        <a href="<?= base_url('assets/materi/' . $materi['file_materi']); ?>" class="btn btn-primary" download>
                            Download Materi
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <!-- End Table -->

    <!-- End of Main Content -->
</main>

<!-- Vendor JS Files -->
<script src="<?= base_url('assets/'); ?>vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="<?= base_url('assets/'); ?>vendor/php-email-form/validate.js"></script>
<script src="<?= base_url('assets/'); ?>vendor/aos/aos.js"></script>
<script src="<?= base_url('assets/'); ?>vendor/typed.js/typed.umd.js"></script>
<script src="<?= base_url('assets/'); ?>vendor/purecounter/purecounter_vanilla.js"></script>
<script src="<?= base_url('assets/'); ?>vendor/waypoints/noframework.waypoints.js"></script>
<script src="<?= base_url('assets/'); ?>vendor/glightbox/js/glightbox.min.js"></script>
<script src="<?= base_url('assets/'); ?>vendor/imagesloaded/imagesloaded.pkgd.min.js"></script>
<script src="<?= base_url('assets/'); ?>vendor/isotope-layout/isotope.pkgd.min.js"></script>
<script src="<?= base_url('assets/'); ?>vendor/swiper/swiper-bundle.min.js"></script>

<!-- Main JS File -->
<script src="<?= base_url('assets/'); ?>js/main.js"></script>
