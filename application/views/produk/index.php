<!-- Begin Page Content -->
<div class="container-fluid">
    <?= $this->session->flashdata('pesan'); ?>
    <div class="row">
        <div class="col-lg-12">
            <?php if (validation_errors()) { ?>
                <div class="alert alert-danger" role="alert">
                    <?= validation_errors(); ?>
                </div>
            <?php } ?>

            <a href="" class="btn btn-primary mb-3" data-toggle="modal" data-target="#produkBaruModal"><i
                    class="fas fa-file-alt"></i> Produk Baru</a>
            <table class="table table-hover table-responsive">
                <thead>
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">Nama Produk</th>
                        <th scope="col">Deskripsi</th>
                        <th scope="col">Harga</th>
                        <th scope="col">Gambar</th>
                        <th scope="col">Pilihan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $a = 1;
                    foreach ($produk as $p) { ?>
                        <tr>
                            <th scope="row"><?= $a++; ?></th>
                            <td><?= $p->nama_produk; ?></td>
                            <td><?= $p->deskripsi; ?></td>
                            <td><?= $p->harga; ?></td>
                            <td>
                                <?php if ($p->image) { ?>
                                    <img src="<?= base_url('assets/img/upload/') . $p->image; ?>"
                                        class="img-fluid img-thumbnail" alt="<?= $p->nama_produk; ?>">
                                <?php } else { ?>
                                    <span>Tidak ada gambar</span>
                                <?php } ?>
                            </td>
                            <td>
                                <a href="<?= base_url('produk/hapusProduk/') . $p->id; ?>"
                                    onclick="return confirm('Kamu yakin akan menghapus <?= $p->nama_produk; ?>?');"
                                    class="badge badge-danger"><i class="fas fa-trash"></i> Hapus</a>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah Produk -->
<div class="modal fade" id="produkBaruModal" tabindex="-1" role="dialog" aria-labelledby="produkBaruModalLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="produkBaruModalLabel">Tambah Produk</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="<?= base_url('produk'); ?>" method="post" enctype="multipart/form-data">
                <div class="modal-body">
                    <!-- Input Nama Produk -->
                    <div class="form-group">
                        <input type="text" class="form-control" id="nama_produk" name="nama_produk"
                            placeholder="Masukkan Nama Produk" value="<?= set_value('nama_produk'); ?>">
                    </div>

                    <!-- Input Deskripsi -->
                    <div class="form-group">
                        <textarea class="form-control" id="deskripsi" name="deskripsi"
                            placeholder="Masukkan Deskripsi Produk"><?= set_value('deskripsi'); ?></textarea>
                    </div>

                    <!-- Input Harga -->
                    <div class="form-group">
                        <input type="text" class="form-control" id="harga" name="harga"
                            placeholder="Masukkan Harga Produk" value="<?= set_value('harga'); ?>">
                    </div>

                    <!-- Input Gambar -->
                    <div class="form-group">
                        <label for="image">Unggah Gambar Produk</label>
                        <input type="file" class="form-control" id="image" name="image" accept="image/*" riqured>
                    </div>

                    <!-- Input PDF -->
                    <div class="form-group">
                        <label for="pdf_file">Unggah File PDF</label>
                        <input type="file" class="form-control" id="pdf_file" name="pdf_file" accept="application/pdf"
                            riqured>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Tambah Produk</button>
                </div>
            </form>

        </div>
    </div>
</div>