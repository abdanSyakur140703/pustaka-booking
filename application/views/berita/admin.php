<!-- Begin Page Content -->
<div class="container-fluid">

    <?= $this->session->flashdata('pesan'); ?>
    <div class="row ">
        <div class="col-lg-12">
            <?php if(validation_errors()){?>
                <div class="alert alert-danger" role="alert">
                    <?= validation_errors();?>
                </div>
            <?php }?>
            <?= $this->session->flashdata('pesan'); ?>
            <a href="" class="btn btn-primary mb-3" data-toggle="modal" data-target="#beritaBaruModal"><i class="fas fa-file-alt"></i> Berita Baru</a>
            <table class="table table-hover table-responsive">
                <thead>
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">Judul</th>
                        <th scope="col">konten</th>
                        <th scope="col">tanggal</th>
                        <th scope="col">penulis</th>
                        <th scope="col">Gambar</th>
                        <th scope="col">Pilihan</th>
                    </tr>
                </thead>
                <tbody>

                    <?php
                        $a = 1;
                        foreach ($berita as $b) { ?>
                    <tr>
                        <th scope="row"><?= $a++; ?></th>
                        <td><?= $b['judul_berita']; ?></td>
                        <td><?= $b['konten']; ?></td>
                        <td><?= $b['tanggal_terbit']; ?></td>
                        <td><?= $b['penulis']; ?></td>
                        <td>
                            <picture>
                                <source srcset="" type="image/svg+xml">
                                <img src="<?= base_url('assets/img/berita/') . $b['gambar'];?>" class="img-fluid img-thumbnail" alt="...">
                            </picture></td>
                        <td>
                            
                            <a href="<?= base_url('berita/hapusBerita/').$b['id_berita'];?>" onclick="return confirm('Kamu yakin akan menghapus <?= $judul.' '.$b['judul_berita'];?> ?');" class="badge badge-danger"><i class="fas fa-trash"></i> Hapus</a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

</div>
<!-- /.container-fluid -->

</div>
<!-- End of Main Content -->

<!-- Modal Tambah buku baru-->
<!-- Modal Tambah berita Baru -->
<div class="modal fade" id="beritaBaruModal" tabindex="-1" role="dialog" aria-labelledby="beritaBaruModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="beritaBaruModalLabel">Tambah berita</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="<?= base_url('berita/tambahBerita'); ?>" method="post" enctype="multipart/form-data">
                <div class="modal-body">
                    <div class="form-group">
                        <input type="text" class="form-control" id="judul_berita" name="judul_berita" placeholder="Masukkan Judul Berita" value="<?= set_value('judul_berita'); ?>">
                    </div>
                    <div class="form-group">
                        <textarea class="form-control" id="konten" name="konten" placeholder="Masukkan Konten Berita" rows="3"><?= set_value('konten'); ?></textarea>
                    </div>
                    <div class="form-group">
                        <label for="tanggal">Tanggal Terbit</label>
                        <input type="date" class="form-control" id="tanggal_terbit" name="tanggal_terbit" value="<?= set_value('tanggal_terbit'); ?>">
                    </div>
                    <div class="form-group">
                        <label for="penulis">Penulis</label>
                        <input type="text" class="form-control" id="penulis" name="penulis" placeholder="Masukkan penulis Berita" value="<?= set_value('penulis'); ?>">
                    </div>
                    <div class="form-group">
                        <label for="image">Poster Berita</label>
                        <div class="custom-file">
                            <input type="file" class="custom-file-input" id="image" name="image">
                            <label class="custom-file-label" for="image">Pilih file gambar...</label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal"><i class="fas fa-ban"></i> Close</button>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-plus-circle"></i> Tambah</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- End of Modal Tambah Event -->

<!-- End of Modal Tambah Buku -->
