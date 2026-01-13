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
            <a href="" class="btn btn-primary mb-3" data-toggle="modal" data-target="#bukuBaruModal"><i class="fas fa-file-alt"></i> Jurnal Baru</a>
            <table class="table table-hover table-responsive">
                <thead>
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">Judul</th>
                        <th scope="col">Pengarang</th>
                        <th scope="col">Penerbit</th>
                        <th scope="col">Tahun Terbit</th>
                        <th scope="col">ISBN</th>
                        <th scope="col">Gambar</th>
                        <th scope="col">Pilihan</th>
                    </tr>
                </thead>
                <tbody>

                    <?php
                        $a = 1;
                        foreach ($buku as $b) { ?>
                    <tr>
                        <th scope="row"><?= $a++; ?></th>
                        <td><?= $b['judul_buku']; ?></td>
                        <td><?= $b['pengarang']; ?></td>
                        <td><?= $b['penerbit']; ?></td>
                        <td><?= $b['tahun_terbit']; ?></td>
                        <td><?= $b['isbn']; ?></td>
                        <td>
                            <picture>
                                <source srcset="" type="image/svg+xml">
                                <img src="<?= base_url('assets/img/upload/') . $b['image'];?>" class="img-fluid img-thumbnail" alt="...">
                            </picture></td>
                        <td>
                            
                            <a href="<?= base_url('buku/hapusbuku/').$b['id'];?>" onclick="return confirm('Kamu yakin akan menghapus <?= $judul.' '.$b['judul_buku'];?> ?');" class="badge badge-danger"><i class="fas fa-trash"></i> Hapus</a>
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
<div class="modal fade" id="bukuBaruModal" tabindex="-1" role="dialog" aria-labelledby="bukuBaruModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="bukuBaruModalLabel">Tambah Jurnal</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="<?= base_url('buku'); ?>" method="post" enctype="multipart/form-data">
    <div class="modal-body">
        <div class="form-group">
            <input type="text" class="form-control form-control-user" id="judul_buku" name="judul_buku" placeholder="Masukkan Judul Buku" value="<?= set_value('judul_buku'); ?>">
        </div>
        <div class="form-group">
            <input type="text" class="form-control form-control-user" id="pengarang" name="pengarang" placeholder="Masukkan nama pengarang" value="<?= set_value('pengarang'); ?>">
        </div>
        <div class="form-group">
            <input type="text" class="form-control form-control-user" id="penerbit" name="penerbit" placeholder="Masukkan nama penerbit" value="<?= set_value('penerbit'); ?>">
        </div>
        <div class="form-group">
    <label for="is_exclusive">Eksklusif</label>
    <input type="checkbox" id="is_exclusive" name="is_exclusive" value="1" <?= isset($buku['is_exclusive']) && $buku['is_exclusive'] == 1 ? 'checked' : '' ?>>
</div>

        <div class="form-group">
            <select name="tahun" class="form-control form-control-user">
                <option value="">Pilih Tahun</option>
                <?php
                for ($i=date('Y'); $i > 1000 ; $i--) { ?>
                    <option value="<?= $i;?>" <?= set_select('tahun', $i); ?>><?= $i;?></option>
                <?php } ?>
            </select>
        </div>
        <div class="form-group">
            <input type="text" class="form-control form-control-user" id="isbn" name="isbn" placeholder="Masukkan ISBN" value="<?= set_value('isbn'); ?>">
        </div>
        <div class="form-group">
    <label for="image">Pilih Sampul Buku</label>
    <div class="custom-file">
        <input type="file" class="custom-file-input" id="image" name="image">
        <label class="custom-file-label" for="image">Pilih file gambar...</label>
    </div>
</div>

<div class="form-group">
    <label for="pdf_file">Pilih File PDF</label>
    <div class="custom-file">
        <input type="file" class="custom-file-input" id="pdf_file" name="pdf_file">
        <label class="custom-file-label" for="pdf_file">Pilih file PDF...</label>
    </div>
</div>
<div class="form-group">
    <textarea class="form-control form-control-user" id="deskripsi" name="deskripsi" placeholder="Masukkan deskripsi jurnal" rows="3"><?= set_value('deskripsi'); ?></textarea>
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
<!-- End of Modal Tambah Buku -->
