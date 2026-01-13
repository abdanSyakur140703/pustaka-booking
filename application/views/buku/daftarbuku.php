<?= $this->session->flashdata('pesan'); ?>
<div class="container mt-5">
<div style="padding: 25px;">
<div class="x_panel">
    <div class="x_content">
        
    <!-- Tampilkan semua produk -->
    <div class="row">
        <!-- looping products -->
        <?php foreach ($buku as $buku) { ?>
    <div class="col-md-2 col-md-3">
        <div class="thumbnail" >
            <img src="<?php echo base_url(); ?>assets/img/upload/<?= $buku->image; ?>" style="max-width:100%; max-height: 100%; height: 200px; width: 180px">

            <div style="padding-bottom:20px;" class="caption">
                <h5 style="min-height:30px;"><?= $buku->judul_buku ?></h5>
                <h5><?= $buku->pengarang ?></h5>
                <h5><?= substr($buku->tahun_terbit, 0, 4) ?></h5>
                <p>
                    <?php
                        echo "<a class='btn btn-outline-primary fas fw fa-file-pdf' href='" . base_url('buku/downloadPdf/' . $buku->id) . "'> PDF</a>";
                    ?>
                    <a class="btn btn-outline-warning fas fw fa-search" href="<?= base_url('home/detailBuku/' . $buku->id); ?>"> Detail</a>
                </p>
            </div>
        </div>
    </div> 
<?php } ?>

            <!-- end looping -->
        </div>
        </div>
    </div>
</div>
        </div>