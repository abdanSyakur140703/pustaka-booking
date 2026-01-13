<main style="@media (min-width: 1200px) { .header~main, .header~#footer { margin-left: 300px; } }">
  <!-- Begin Page Content -->
  
  <!-- Page Title -->
  <div class="page-title dark-background">
    <div class="container d-lg-flex justify-content-between align-items-center">
      <h1 class="mb-2 mb-lg-0">Daftar Event</h1>
      <nav class="breadcrumbs">
        <ol>
          <li><a href="<?= base_url() ?>">Beranda</a></li>
          <li class="current">Event</li>
        </ol>
      </nav>
    </div>
  </div>
  <!-- End Page Title -->

  <!-- Portfolio Section -->
  <section id="events" class="events section light-background">
    <!-- Section Title -->
    <div class="container section-title">
      <h2>Daftar Event</h2>
      <p>Temukan informasi event terbaru dan menarik yang bisa Anda ikuti.</p>
    </div>
    <!-- End Section Title -->

    <div class="container">
      <div class="isotope-layout" data-default-filter="*" data-layout="masonry" data-sort="original-order">
        <div class="row gy-4 isotope-container">
          <?php if (!empty($events)) : ?>
            <?php foreach ($events as $event) : ?>
              <style>
                .portfolio-content img {
                  width: 100%;
                  height: 300px;
                  object-fit: cover;
                }
                .portfolio-content {
                  background: #fff;
                  border-radius: 10px;
                  box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
                  overflow: hidden;
                }
                .portfolio-info {
                  padding: 20px;
                  text-align: center;
                }
                .portfolio-info h4 {
                  font-size: 18px;
                  color: #333;
                  margin-bottom: 10px;
                }
                .portfolio-info p {
                  font-size: 14px;
                  color: #555;
                  margin-bottom: 15px;
                }
                .portfolio-info a {
                  font-size: 18px;
                  margin: 0 5px;
                 
                  text-decoration: none;
                }
                .portfolio-info a:hover {
                  
                }
              </style>
              <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-app">
                <div class="portfolio-content h-100">
                  <img src="<?= base_url('assets/img/events/' . (!empty($event->gambar) ? htmlspecialchars($event->gambar) : 'default.png')) ?>" 
                       alt="<?= htmlspecialchars($event->judul_event) ?>" 
                       class="img-fluid">
                  <div class="portfolio-info">
                    <h4><?= date('d M Y', strtotime($event->tanggal_event)) ?></h4>
                    <p><?= htmlspecialchars($event->judul_event) ?></p>
                    <p><strong>Lokasi:</strong> <?= htmlspecialchars($event->lokasi) ?></p>
                    <a href="<?= base_url('events/detailEvent/' . $event->id_event) ?>"class="btn btn-primary btn-lg">detail event</a>
                    
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          <?php else : ?>
            <div class="col-12">
              <p class="text-center">Belum ada event yang tersedia saat ini.</p>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </section>
  <!-- End Portfolio Section -->
</main>
