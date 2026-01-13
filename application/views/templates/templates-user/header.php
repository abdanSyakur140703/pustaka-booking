
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  
  <meta content="" name="description">
  <meta content="" name="keywords">

  <!-- Favicons -->
  <link href="<?= base_url('assets/'); ?>img/favicon.png" rel="icon">
  <link href="<?= base_url('assets/'); ?>img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Raleway:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

  <!-- Vendor CSS Files -->

  <link href="<?= base_url('assets/'); ?>vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="<?= base_url('assets/'); ?>vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="<?= base_url('assets/'); ?>vendor/aos/aos.css" rel="stylesheet">
  <link href="<?= base_url('assets/'); ?>vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
  <link href="<?= base_url('assets/'); ?>vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

  <!-- Main CSS File -->
  <link href="<?= base_url('assets/'); ?>css/main.css" rel="stylesheet" type="text/css">

  <!-- =======================================================
  * Template Name: iPortfolio
  * Template URL: https://bootstrapmade.com/iportfolio-bootstrap-portfolio-websites-template/
  * Updated: Jun 29 2024 with Bootstrap v5.3.3
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->
</head>

<body class="index-page">

  <header id="header" class="header dark-background d-flex flex-column">
  <?php
    if (!empty($this->session->userdata('email'))) { ?>
    <i class="header-toggle d-xl-none bi bi-list"></i>
    
    <div class="profile-img">
        <img src="<?= base_url('assets/img/profile/') . $user_image; ?>" alt="" class="img-fluid rounded-circle">
    </div>


    <a href="index.html" class="logo d-flex align-items-center justify-content-center">
      <!-- Uncomment the line below if you also wish to use an image logo -->
      <!-- <img src="<?= base_url('assets/img/profile/'); ?>img/logo.png" alt=""> -->
      <h1 class="sitename"><?= $user; ?></h1>
    </a>

    <div class="social-links text-center">
    <div class="icon-text">
      <a href="<?= base_url('member/myprofil'); ?>" class="twitter"><i class="bi bi-person-circle"></i> </a>
      <span>Profil</span>
    </div>
    <div class="icon-text">
      <a href="<?= base_url('member/logout'); ?>" class="facebook"><i class="bi bi-box-arrow-right"></i>     </a>
      <span>Log out</span>
      </div>
    </div>

    <nav id="navmenu" class="navmenu">
      <ul>
      <li><a href="#hero" class="active"><i class="bi bi-house navicon"></i> Home</a></li>
<li><a href="#about"><i class="bi bi-person navicon"></i> About</a></li>
<li><a href="#ebook"><i class="bi bi-book navicon"></i> e-book</a></li>
<li><a href="#event"><i class="bi bi-calendar-event navicon"></i> Event</a></li>

<li><a href="#materi-kuliah"><i class="bi bi-collection navicon"></i> Materi kuliah</a></li>
<li><a href="#berita"><i class="bi bi-newspaper navicon"></i> Berita</a></li>
<li><a href="#e-commerce"><i class="bi bi-cart navicon"></i> e-commerce</a></li>
<li><a href="#membership"><i class="bi bi-people navicon"></i> Membership</a></li>
<li><a href="#contact"><i class="bi bi-telephone navicon"></i> Contact</a></li>
      </ul>
    </nav>
    <?php }else { ?>
        <i class="header-toggle d-xl-none bi bi-list"></i>
    
    <div class="profile-img">
        <img src="<?= base_url('assets/img/profile/default.jpg'); ?>" alt="" class="img-fluid rounded-circle">
    </div>


    <a href="index.html" class="logo d-flex align-items-center justify-content-center">
      <!-- Uncomment the line below if you also wish to use an image logo -->
      <h1 class="sitename">pengguna</h1>
    </a>

    <div class="social-links text-center">
    <div class="icon-text">
        <a class="nav-item nav-link" data-toggle="modal" data-target="#daftarModal" href="#"><i class="bi bi-person-plus"></i></a>
        <span>Daftar</span>
    </div>
    <div class="icon-text">
        <a class="nav-item nav-link" data-toggle="modal" data-target="#loginModal" href="#"><i class="bi bi-box-arrow-in-right"></i></a>
        <span>Login</span>
    </div>
</div>


    <nav id="navmenu" class="navmenu">
      <ul>
      <li><a href="#hero" class="active"><i class="bi bi-house navicon"></i> Home</a></li>
<li><a href="#about"><i class="bi bi-person navicon"></i> About</a></li>
<li><a href="#ebook"><i class="bi bi-book navicon"></i> e-book</a></li>
<li><a href="#event"><i class="bi bi-calendar-event navicon"></i> Event</a></li>

<li><a href="#materi-kuliah"><i class="bi bi-collection navicon"></i> Materi kuliah</a></li>
<li><a href="#berita"><i class="bi bi-newspaper navicon"></i> Berita</a></li>
<li><a href="#e-commerce"><i class="bi bi-cart navicon"></i> e-commerce</a></li>
<li><a href="#membership"><i class="bi bi-people navicon"></i> Membership</a></li>
<li><a href="#contact"><i class="bi bi-telephone navicon"></i> Contact</a></li>

      </ul>
    </nav>
        <?php } ?>
  </header>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>