

  <main class="main">

    <!-- Page Title -->
    <div class="page-title dark-background">
      <div class="container d-lg-flex justify-content-between align-items-center">
        <h1 class="mb-2 mb-lg-0">Jurnal Details</h1>
        <nav class="breadcrumbs">
          <ol>
            <li><a href="index.html">Home</a></li>
            <li class="current">Jurnal Details</li>
          </ol>
        </nav>
      </div>
    </div><!-- End Page Title -->

    <!-- Portfolio Details Section -->
    <section id="portfolio-details" class="portfolio-details section">

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row gy-4">

          <div class="col-lg-8">
          <div class="portfolio-details-slider">
  <div class="swiper-wrapper align-items-center">
    <div class="swiper-slide">
    <style>
    .portfolio-details-slider img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
</style>
      <img src="<?php echo base_url(); ?>assets/img/upload/<?= $gambar; ?>" alt="">
    </div>
  </div>
</div>

          </div>

          <div class="col-lg-4">
            <div class="portfolio-info" data-aos="fade-up" data-aos-delay="200">
              <h3>jurnal information</h3>
              <ul>
                <li><strong>Judul</strong>: <?= $judul; ?></li>
                <li><strong>Penerbit</strong>: <?= $penerbit ?></li>
                <li><strong>Tahun terbit</strong>: <?= substr($tahun, 0, 4) ?></li>
                <li><strong>isbn</strong>: <?= $isbn ?></li>
              </ul>
            </div>
            <div class="portfolio-description" data-aos="fade-up" data-aos-delay="300">
              <h2>Abstrak</h2>
              <p>
              <?= $deskripsi?>
              </p>
            </div>
          </div>

        </div>

      </div>

    </section><!-- /Portfolio Details Section -->

  </main>

  
  <!-- Scroll Top -->
  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Preloader -->
  <div id="preloader"></div>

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

</body>

