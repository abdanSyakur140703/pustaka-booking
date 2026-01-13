<main style="@media (min-width: 1200px) {
    .header~main, .header~#footer {
        margin-left: 300px;
    }
}"><!-- Begin Page Content --><!-- Page Title -->
  <div class="page-title dark-background">
    <div class="container d-lg-flex justify-content-between align-items-center">
      <h1 class="mb-2 mb-lg-0">publikasi</h1>
      <nav class="breadcrumbs">
        <ol>
          <li>Home</li>
          <li class="current">publikasi</li>
        </ol>
      </nav>
    </div>
  </div><!-- End Page Title -->
  <!-- Portfolio Section -->
  <section id="portfolio" class="portfolio section light-background">
    <!-- Section Title -->
    <div class="container section-title">
      <h2>Publikasi</h2>
      <p>Magnam dolores commodi suscipit. Necessitatibus eius consequatur ex aliquid fuga eum quidem. Sit sint
        consectetur velit. Quisquam quos quisquam cupiditate. Et nemo qui impedit suscipit alias ea. Quia fugiat sit in
        iste officiis commodi quidem hic quas.</p>
    </div><!-- End Section Title -->
    <div class="container">
      <div class="isotope-layout" data-default-filter="*" data-layout="masonry" data-sort="original-order">
        <div class="row gy-4 isotope-container">
          <?php
          // Hapus atau komentari array_slice
          // $limited_buku = array_slice($buku, 0, 3); // Ambil hanya 3 buku pertama
          foreach ($buku as $buku) { ?>
            <style>
              .portfolio-content img {
                width: 100%;
                height: 550px;
                object-fit: cover;
              }
            </style>
            <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-app">
              <div class="portfolio-content h-100">
                <img src="<?php echo base_url(); ?>assets/img/upload/<?= $buku->image; ?>" class="img-fluid" alt="">
                <div class="portfolio-info">
                  <h4><?= substr($buku->tahun_terbit, 0, 4) ?></h4>
                  <p><?= $buku->judul_buku ?></p>
                  <?php
                  echo "<a class='preview-link ' href='" . base_url('buku/downloadPdf/' . $buku->id) . "'><i class='bi bi-file-earmark-pdf'></i></a>";
                  ?>
                  <a class="details-link" href="<?= base_url('home/detailBuku/' . $buku->id); ?>"><i
                      class="bi bi-zoom-in"></i></a>
                </div>
              </div>
            </div>
          <?php } ?>
        </div>
      </div>
    </div>
  </section><!-- /Portfolio Section -->
  <!-- End of Main Content -->
</main>