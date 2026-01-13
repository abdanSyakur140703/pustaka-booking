<!-- Begin Page Content -->
<div class="container-fluid">
    <?= $this->session->flashdata('pesan'); ?>
    <div class="row">
        <div class="col-lg-6">
            <?php if (validation_errors()) { ?>
                <div class="alert alert-danger" role="alert">
                    <?= validation_errors(); ?>
                </div>
            <?php } ?>
            <?= $this->session->flashdata('pesan'); ?>
            <?php foreach ($buku as $b) { ?>
                <form action="<?= base_url('buku/updateBuku'); ?>" method="post" enctype="multipart/form-data">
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
    </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal"><i class="fas fa-ban"></i> Close</button>
        <button type="submit" class="btn btn-primary"><i class="fas fa-plus-circle"></i> Update</button>
    </div>
                </form>
            <?php } ?>
        </div>
    </div>
</div>