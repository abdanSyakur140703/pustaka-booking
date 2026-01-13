<main class="main">

  <!-- Hero Section -->
  <section id="hero" class="hero section dark-background">

    <img src="<?= base_url('assets/'); ?>img/hero-bg.jpg" alt="" data-aos="fade-in" class="">

    <div class="container" data-aos="fade-up" data-aos-delay="100">
      <h2>Alex Smith</h2>
      <p>I'm <span class="typed" data-typed-items="Designer, Developer, Freelancer, Photographer">Designer</span><span
          class="typed-cursor typed-cursor--blink" aria-hidden="true"></span><span
          class="typed-cursor typed-cursor--blink" aria-hidden="true"></span></p>
    </div>

  </section><!-- /Hero Section -->

  <!-- About Section -->
  <section id="about" class="about section">

    <!-- Section Title -->
    <div class="container section-title" data-aos="fade-up">
      <h2>About</h2>
      <p>Magnam dolores commodi suscipit. Necessitatibus eius consequatur ex aliquid fuga eum quidem. Sit sint
        consectetur velit. Quisquam quos quisquam cupiditate. Et nemo qui impedit suscipit alias ea. Quia fugiat sit in
        iste officiis commodi quidem hic quas.</p>
    </div><!-- End Section Title -->

    <div class="container" data-aos="fade-up" data-aos-delay="100">

      <div class="row gy-4 justify-content-center">
        <div class="col-lg-4">
          <img src="assets/img/my-profile-img.jpg" class="img-fluid" alt="">
        </div>
        <div class="col-lg-8 content">
          <h2>UI/UX Designer &amp; Web Developer.</h2>
          <p class="fst-italic py-3">
            Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et
            dolore
            magna aliqua.
          </p>
          <div class="row">
            <div class="col-lg-6">
              <ul>
                <li><i class="bi bi-chevron-right"></i> <strong>Birthday:</strong> <span>1 May 1995</span></li>
                <li><i class="bi bi-chevron-right"></i> <strong>Website:</strong> <span>www.example.com</span></li>
                <li><i class="bi bi-chevron-right"></i> <strong>Phone:</strong> <span>+123 456 7890</span></li>
                <li><i class="bi bi-chevron-right"></i> <strong>City:</strong> <span>New York, USA</span></li>
              </ul>
            </div>
            <div class="col-lg-6">
              <ul>
                <li><i class="bi bi-chevron-right"></i> <strong>Age:</strong> <span>30</span></li>
                <li><i class="bi bi-chevron-right"></i> <strong>Degree:</strong> <span>Master</span></li>
                <li><i class="bi bi-chevron-right"></i> <strong>Email:</strong> <span>email@example.com</span></li>
                <li><i class="bi bi-chevron-right"></i> <strong>Freelance:</strong> <span>Available</span></li>
              </ul>
            </div>
          </div>
          <p class="py-3">
            Officiis eligendi itaque labore et dolorum mollitia officiis optio vero. Quisquam sunt adipisci omnis et ut.
            Nulla accusantium dolor incidunt officia tempore. Et eius omnis.
            Cupiditate ut dicta maxime officiis quidem quia. Sed et consectetur qui quia repellendus itaque neque.
          </p>
          <a href="<?= base_url('aboutUs/index'); ?>" class="btn btn-primary btn-lg">More about us</a>
        </div>

      </div>

    </div>

  </section>

  <!-- Portfolio Section -->
  <section id="ebook" class="portfolio section light-background">

    <!-- Section Title -->
    <div class="container section-title" data-aos="fade-yup">
      <h2>e-book</h2>
      <p>Magnam dolores commodi suscipit. Necessitatibus eius consequatur ex aliquid fuga eum quidem. Sit sint
        consectetur velit. Quisquam quos quisquam cupiditate. Et nemo qui impedit suscipit alias ea. Quia fugiat sit in
        iste officiis commodi quidem hic quas.</p>
    </div><!-- End Section Title -->

    <div class="container">
      <div class="isotope-layout" data-default-filter="*" data-layout="masonry" data-sort="original-order">



        <div class="row gy-4 isotope-container" data-aos="fade-up" data-aos-delay="200">
          <?php
          $limited_buku = array_slice($buku, 0, 3); // Ambil hanya 3 buku pertama
          foreach ($limited_buku as $buku) { ?>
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
      <div class="text-center mt-4">
        <a href="<?= base_url('publikasi/index'); ?>" class="btn btn-primary btn-lg">Lihat Semua Publikasi</a>
      </div>

  </section><!-- /Portfolio Section -->
  <section id="event" class="materi-kuliah section ">

    <!-- Section Title -->
    <div class="container section-title" data-aos="fade-up">
      <h2>event</h2>
      <p>Temukan event terbaru yang dapat membantu kamu dalam belajar. Klik tombol di bawah untuk melihat lebih banyak
        event.</p>
      <a href="<?= base_url('events'); ?>" class="btn btn-primary btn-lg">Lihat Semua Event</a>
    </div><!-- End Section Title -->

  </section><!-- /Materi Kuliah Section -->
  <section id="materi-kuliah" class="materi-kuliah section light-background">

    <!-- Section Title -->
    <div class="container section-title" data-aos="fade-up">
      <h2>Materi Kuliah</h2>
      <p>Temukan materi kuliah terbaru yang dapat membantu kamu dalam belajar. Klik tombol di bawah untuk melihat lebih
        banyak materi.</p>
      <a href="<?= base_url('mataKuliah/index'); ?>" class="btn btn-primary btn-lg">Lihat Semua Materi</a>
    </div><!-- End Section Title -->

  </section><!-- /Materi Kuliah Section -->
  <section id="berita" class="materi-kuliah section ">

    <!-- Section Title -->
    <div class="container section-title" data-aos="fade-up">
      <h2>Berita</h2>
      <p>Temukan berita terbaru yang dapat membantu kamu dalam belajar. Klik tombol di bawah untuk melihat lebih banyak
        event.</p>
      <a href="<?= base_url('berita'); ?>" class="btn btn-primary btn-lg">Lihat Semua Berita</a>
    </div><!-- End Section Title -->

  </section><!-- /Materi Kuliah Section -->
  <section id="e-commerce" class="online-shop section light-background">

    <!-- Section Title -->
    <div class="container section-title" data-aos="fade-up">
      <h2>e-commerce</h2>
      <p>Temukan berbagai buku, jurnal, dan produk lain yang tersedia untuk mendukung pembelajaran Anda. Jelajahi
        koleksi kami dan dapatkan yang terbaik untuk kebutuhan akademik Anda.</p>
    </div><!-- End Section Title -->

    <div class="container" data-aos="fade-up" data-aos-delay="100">
      <div class="row gy-4">

        <?php
        // Menampilkan hanya 3 produk di halaman depan
        $limited_products = array_slice($produk, 0, 3);
        foreach ($limited_products as $item) { ?>
          <div class="col-lg-4 col-md-6">
            <div class="product-item"
              style="border: 1px solid #ddd; border-radius: 5px; padding: 15px; text-align: center;">
              <img src="<?= base_url(); ?>assets/img/upload/<?= $item->image; ?>" class="img-fluid"
                alt="<?= $item->nama_produk; ?>" style="width: 150px; height: 150px; object-fit: cover;">
              <!-- Atur ukuran gambar -->
              <div class="product-info">
                <h4
                  style="margin: 10px 0; font-size: 1.2em; height: 50px; overflow: hidden; text-overflow: ellipsis; display: block; white-space: nowrap;">
                  <?= $item->nama_produk; ?>
                </h4> <!-- Atur ukuran font dan tinggi -->
                <span class="price" style="font-weight: bold; color: #007bff; font-size: 1.2em;">Rp
                  <?= number_format($item->harga, 0, ',', '.'); ?></span> <!-- Atur ukuran font -->
              </div>
            </div>
          </div>
        <?php } ?>




      </div>

      <!-- Button ke halaman online shop yang lebih lengkap -->
      <div class="text-center mt-4">
        <a href="<?= base_url('produk/halaman'); ?>" class="btn btn-primary btn-lg">Lihat Semua Produk</a>
      </div>

    </div>

  </section><!-- /Online Shop Section -->
  <!-- Services Section -->
  <section id="membership" class="services section">

    <!-- Section Title -->
    <div class="container section-title" data-aos="fade-up">
      <h2>Membership</h2>
      <p>Dengan bergabung sebagai member, Anda akan mendapatkan akses penuh ke semua artikel dan jurnal dalam format
        PDF, serta berbagai keuntungan eksklusif lainnya.</p>
    </div><!-- End Section Title -->

    <div class="container">

      <div class="row gy-4">

        <div class="col-lg-4 col-md-6 service-item d-flex" data-aos="fade-up" data-aos-delay="100">
          <div class="icon flex-shrink-0"><i class="bi bi-key"></i></div>
          <div>
            <h4 class="title"><a class="stretched-link">Akses Penuh ke PDF</a></h4>
            <p class="description">Dapatkan akses tanpa batas ke semua artikel dan jurnal dalam format PDF untuk
              kebutuhan riset dan studi Anda.</p>
          </div>
        </div>
        <!-- End Service Item -->

        <div class="col-lg-4 col-md-6 service-item d-flex" data-aos="fade-up" data-aos-delay="200">
          <div class="icon flex-shrink-0"><i class="bi bi-currency-dollar"></i></div>
          <div>
            <h4 class="title"><a class="stretched-link">Harga Membership</a></h4>
            <p class="description">Dapatkan semua manfaat keanggotaan dengan harga terjangkau. <strong>Hanya Rp
                20.000</strong>.</p>
          </div>
        </div><!-- End Service Item -->

        <div class="text-center mt-4">
          <!-- Tombol untuk membuka modal -->
          <?php if ($this->session->userdata('email')): ?>
            <a href="#membershipModal" class="btn btn-primary btn-lg" data-toggle="modal">Join Membership</a>
          <?php else: ?>
            <a href="#loginModal" class="btn btn-primary btn-lg" data-toggle="modal">Login untuk Join Membership</a>
          <?php endif; ?>

          <!-- Include Modal Membership -->


          <!-- Include JS -->
          <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
          <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
          <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

        </div>


      </div>

    </div>

  </section><!-- /Services Section -->



  <!-- Contact Section -->
  <section id="contact" class="contact section light-background">

    <!-- Section Title -->
    <div class="container section-title" data-aos="fade-up">
      <h2>Contact</h2>
      <p>Necessitatibus eius consequatur ex aliquid fuga eum quidem sint consectetur velit</p>
    </div><!-- End Section Title -->

    <div class="container" data-aos="fade-up" data-aos-delay="100">

      <div class="row gy-4">

        <div class="col-lg-5">

          <div class="info-wrap">
            <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="200">
              <i class="bi bi-geo-alt flex-shrink-0"></i>
              <div>
                <h3>Address</h3>
                <p>A108 Adam Street, New York, NY 535022</p>
              </div>
            </div><!-- End Info Item -->

            <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="300">
              <i class="bi bi-telephone flex-shrink-0"></i>
              <div>
                <h3>Call Us</h3>
                <p>+1 5589 55488 55</p>
              </div>
            </div><!-- End Info Item -->

            <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="400">
              <i class="bi bi-envelope flex-shrink-0"></i>
              <div>
                <h3>Email Us</h3>
                <p>info@example.com</p>
              </div>
            </div><!-- End Info Item -->

            <iframe
              src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15861.759689626108!2d106.81165492500539!3d-6.337019346804088!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69edcd83bf20e1%3A0x1fdd3058d9eee63b!2sRW.5%2C%20Srengseng%20Sawah%2C%20Jagakarsa%2C%20South%20Jakarta%20City%2C%20Jakarta!5e0!3m2!1sen!2sid!4v1727682031877!5m2!1sen!2sid"
              frameborder="0" style="border:0; width: 100%; height: 270px;" allowfullscreen="" loading="lazy"
              referrerpolicy="no-referrer-when-downgrade"></iframe>
          </div>
        </div>


      </div>

    </div>

  </section><!-- /Contact Section -->

</main>

<footer id="footer" class="footer position-relative light-background">



</footer>

<!-- Scroll Top -->
<a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i
    class="bi bi-arrow-up-short"></i></a>

<!-- Preloader -->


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

</html>