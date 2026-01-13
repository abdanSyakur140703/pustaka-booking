<main style="@media (min-width: 1200px) {
    .header~main, .header~#footer {
        margin-left: 300px;
    }
}"><!-- Begin Page Content --><!-- Page Title -->
    <div class="page-title dark-background">
      <div class="container d-lg-flex justify-content-between align-items-center">
        <h1 class="mb-2 mb-lg-0">Profil</h1>
        <nav class="breadcrumbs">
          <ol>
            <li>Home</li>
            <li class="current">profil</li>
          </ol>
        </nav>
      </div>
    </div><!-- End Page Title -->
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-6 justify-content-x">
            <?= $this->session->flashdata('pesan'); ?>
        </div>
    </div>
    <div class="card mb-3" style="max-width: 540px;">
    <div class="row no-gutters">
        <div class="col-md-4">
            <img src="<?= base_url('assets/img/profile/') . $image; ?>" class="card-img" alt="...">
        </div>
        <div class="col-md-8">
            <div class="card-body">
                <h5 class="card-title"><?= $user; ?></h5>
                <p class="card-text"><?= $email; ?></p>
                <p class="card-text"><small class="text-muted">Jadi member sejak: <br><b><?= date('d F Y', $tanggal_input); ?></b></small></p>
            </div>
            <div class="btn btn-info ml-3 my-3">
                <a href="<?= base_url('member/ubahprofil'); ?>" class="text text-white"><i class="fas fa-user-edit"></i> Ubah Profil</a>
            </div>
        </div>
    </div>
    </div>
</div>
<!-- /.container-fluid -->

</div>
<!-- End of Main Content -->
</main>