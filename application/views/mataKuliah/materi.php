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
                        <th scope="col">Deskrips</th>
                        <th scope="col">Tanggal Upload</th>
                        <th scope="col">Pilihan</th>
                    </tr>
                </thead>
                <tbody>

                    <?php
                        $a = 1;
                        foreach ($materi as $m) { ?>
                    <tr>
                        <th scope="row"><?= $a++; ?></th>
                        <td><?= $m['judul_materi']; ?></td>
                        <td><?= $m['deskripsi']; ?></td>
                        <td><?= $m['tanggal_upload']; ?></td>          
                            
                        </td><td>
                        <a href="<?= base_url('mataKuliah/hapusMateri/').$m['id_materi'];?>" onclick="return confirm('Kamu yakin akan menghapus <?= $judul.' '.$m['judul_materi'];?> ?');" class="badge badge-danger"><i class="fas fa-trash"></i> Hapus</a>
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
                <h5 class="modal-title" id="bukuBaruModalLabel">Tambah Materi</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="<?= base_url('mataKuliah/materi'); ?>" method="post" enctype="multipart/form-data">
    <div class="modal-body">
        <div class="form-group">
            <input type="text" class="form-control form-control-user" id="judul_materi" name="judul_materi" placeholder="Masukkan Judul Materi" value="<?= set_value('judul_buku'); ?>">
        </div>
        

<div class="form-group">
    <label for="file_materi">Pilih File </label>
    <div class="custom-file">
        <input type="file" class="custom-file-input" id="file_materi" name="file_materi">
        <label class="custom-file-label" for="file_materi">Pilih file...</label>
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
