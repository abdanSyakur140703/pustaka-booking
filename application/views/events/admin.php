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
            <a href="" class="btn btn-primary mb-3" data-toggle="modal" data-target="#eventBaruModal"><i class="fas fa-file-alt"></i> Jurnal Baru</a>
            <table class="table table-hover table-responsive">
                <thead>
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">Judul</th>
                        <th scope="col">deskripsi</th>
                        <th scope="col">tanggal</th>
                        <th scope="col">waktu</th>
                        <th scope="col">lokasi</th>
                        <th scope="col">Gambar</th>
                        <th scope="col">Pilihan</th>
                    </tr>
                </thead>
                <tbody>

                    <?php
                        $a = 1;
                        foreach ($events as $e) { ?>
                    <tr>
                        <th scope="row"><?= $a++; ?></th>
                        <td><?= $e['judul_event']; ?></td>
                        <td><?= $e['deskripsi']; ?></td>
                        <td><?= $e['tanggal_event']; ?></td>
                        <td><?= $e['waktu_event']; ?></td>
                        <td><?= $e['lokasi']; ?></td>
                        <td>
                            <picture>
                                <source srcset="" type="image/svg+xml">
                                <img src="<?= base_url('assets/img/events/') . $e['gambar'];?>" class="img-fluid img-thumbnail" alt="...">
                            </picture></td>
                        <td>
                            
                            <a href="<?= base_url('events/hapusEvent/').$e['id_event'];?>" onclick="return confirm('Kamu yakin akan menghapus <?= $judul.' '.$e['judul_event'];?> ?');" class="badge badge-danger"><i class="fas fa-trash"></i> Hapus</a>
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
<!-- Modal Tambah Event Baru -->
<div class="modal fade" id="eventBaruModal" tabindex="-1" role="dialog" aria-labelledby="eventBaruModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="eventBaruModalLabel">Tambah Event</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="<?= base_url('events/tambahEvent'); ?>" method="post" enctype="multipart/form-data">
                <div class="modal-body">
                    <div class="form-group">
                        <input type="text" class="form-control" id="judul_event" name="judul_event" placeholder="Masukkan Judul Event" value="<?= set_value('judul_event'); ?>">
                    </div>
                    <div class="form-group">
                        <textarea class="form-control" id="deskripsi" name="deskripsi" placeholder="Masukkan Deskripsi Event" rows="3"><?= set_value('deskripsi'); ?></textarea>
                    </div>
                    <div class="form-group">
                        <label for="tanggal">Tanggal Event</label>
                        <input type="date" class="form-control" id="tanggal_event" name="tanggal_event" value="<?= set_value('tanggal_event'); ?>">
                    </div>
                    <div class="form-group">
                        <label for="waktu">Waktu Event</label>
                        <input type="time" class="form-control" id="waktu_event" name="waktu_event" value="<?= set_value('waktu_event'); ?>">
                    </div>
                    <div class="form-group">
                        <label for="lokasi">Lokasi Event</label>
                        <input type="text" class="form-control" id="lokasi" name="lokasi" placeholder="Masukkan Lokasi Event" value="<?= set_value('lokasi'); ?>">
                    </div>
                    <div class="form-group">
                        <label for="image">Poster Event</label>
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
