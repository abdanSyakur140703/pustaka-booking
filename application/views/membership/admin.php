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

            <table class="table table-hover table-responsive">
                <thead>
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">ID Membership</th>
                        <th scope="col">Harga</th>
                        <th scope="col">Tanggal Input</th>
                        <th scope="col">Pilihan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $a = 1;
                    foreach ($membership as $m) { ?>
                        <tr>
                            <th scope="row"><?= $a++; ?></th>
                            <td><?= $m['id_membership']; ?></td>
                            <td><?= number_format($m['harga']); ?></td>
                            <td><?= date('d F Y H:i', $m['tanggal_input']); ?></td>
                            <td>
                                <a href="#" class="btn btn-warning btn-sm" data-toggle="modal"
                                    data-target="#membershipModal<?= $m['id_membership']; ?>">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                            </td>
                        </tr>

                        <!-- Modal Edit Membership -->
                        <div class="modal fade" id="membershipModal<?= $m['id_membership']; ?>" tabindex="-1" role="dialog"
                            aria-labelledby="membershipModalLabel" aria-hidden="true">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="membershipModalLabel">Edit Membership</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <form action="<?= base_url('membership/gantiHarga'); ?>" method="post">
                                        <div class="modal-body">
                                            <!-- Input ID Membership (Hidden) -->
                                            <input type="hidden" name="id_membership" value="<?= $m['id_membership']; ?>">

                                            <!-- Input Harga Membership -->
                                            <div class="form-group">
                                                <label for="harga">Harga Membership</label>
                                                <input type="text" class="form-control" id="harga" name="harga"
                                                    placeholder="Masukkan Harga Membership" value="<?= $m['harga']; ?>">
                                            </div>
                                        </div>

                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary"
                                                data-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah Membership -->
<div class="modal fade" id="membershipModal" tabindex="-1" role="dialog" aria-labelledby="membershipModalLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="membershipModalLabel">Edit Membership</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="<?= base_url('membership/gantiHarga'); ?>" method="post" enctype="multipart/form-data">
                <div class="modal-body">
                    <!-- Input Nama Membership -->


                    <!-- Input Harga Membership -->
                    <div class="form-group">
                        <input type="text" class="form-control" id="harga" name="harga"
                            placeholder="Masukkan Harga Membership" value="<?= set_value('harga'); ?>">
                    </div>


                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Edit Membership</button>
                </div>
            </form>

        </div>
    </div>
</div>