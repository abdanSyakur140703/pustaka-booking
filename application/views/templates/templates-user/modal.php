<!-- login modal -->
<script type="text/javascript" src="https://app.stg.midtrans.com/snap/snap.js"
    data-client-key="SB-Mid-client-zGJ37RCxQregac9y"></script>
<div class="modal fade" tabindex="-1" id="loginModal" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Login Member</h5>
            </div>
            <form action="<?= base_url('member'); ?>" method="post">
                <div class="modal-body">
                    <div class="form-group row">
                        <label for="email" class="col-sm-2 col-form-label">Email</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" id="email" name="email" placeholder="Alamat Email">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="inputPassword" class="col-sm-2 col-form-label">Password</label>
                        <div class="col-sm-10">
                            <input type="password" class="form-control" id="password" name="password"
                                placeholder="Password">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-outline-primary">Log in</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!--/login modal -->
<!-- daftar modal -->
<div class="modal fade" tabindex="-1" id="daftarModal" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Daftar Anggota</h5>
            </div>
            <form action="<?= base_url('member/daftar'); ?>" method="post">
                <div class="modal-body">
                    <div class="form-group">
                        <input type="text" class="form-control form-control-user" id="nama" name="nama"
                            placeholder="Nama Lengkap">
                    </div>
                    <div class="form-group">
                        <input type="text" class="form-control form-control-user" id="alamat" name="alamat"
                            placeholder="Alamat Lengkap">
                    </div>
                    <div class="form-group">
                        <input type="text" class="form-control form-control-user" id="email" name="email"
                            placeholder="Alamat Email">
                    </div>
                    <div class="form-group">
                        <input type="tel" class="form-control form-control-user" id="no_tlp" name="no_tlp"
                            placeholder="Masukkan nomor telepon" pattern="[0-9]{10,15}" required>
                    </div>
                    <div class="form-group">
                        <input type="password" class="form-control form-control-user" id="password1" name="password1"
                            placeholder="Password">
                    </div>
                    <div class="form-group">
                        <input type="password" class="form-control form-control-user" id="password2" name="password2"
                            placeholder="Ulangi Password">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-outline-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!--/end of Modal Daftar -->
<!-- modal info-->
<div class="modal fade" tabindex="-1" id="modalinfo" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Informasi</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <span class="alert alert-message alert-success">Waktu Pengambilan Buku 1x24 jam dari Booking!!!</span>
            </div>
            <div class="modal-footer">
                <a class="btn btn-outline-info" href="<?= base_url(); ?>">Ok</a>
            </div>
        </div>
    </div>
</div>
<!--/modal info -->
<!-- daftar modal -->
<!-- Modal HTML -->
<div class="modal fade" tabindex="-1" id="membershipModal" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Membership</h5>
            </div>
            <form id="payment-form" method="post">
                <div class="modal-body">
                    <!-- Input untuk menampilkan nama pengguna -->
                    <div class="form-group">
                        <!-- Label untuk memberikan keterangan pada input nama -->
                        <label for="nama">Nama Pengguna</label>
                        <input type="text" class="form-control form-control-user" id="nama" name="nama"
                            value="<?= $user; ?>" readonly>
                    </div>
                    <!-- Input untuk menampilkan email pengguna -->
                    <div class="form-group">
                        <!-- Label untuk memberikan keterangan pada input email -->
                        <label for="email">Email Pengguna</label>
                        <input type="email" class="form-control form-control-user" id="email" name="email"
                            value="<?= $email ?>" readonly>
                    </div>
                    <!-- Input untuk menampilkan nomor telepon pengguna -->
                    <div class="form-group">
                        <!-- Label untuk memberikan keterangan pada input nomor telepon -->
                        <label for="no_tlp">Nomor Telepon</label>
                        <input type="tel" class="form-control form-control-user" id="no_tlp" name="no_tlp"
                            value="<?= $no_tlp ?>" readonly>
                    </div>
                    <!-- Input tersembunyi untuk menyimpan Snap Token -->
                    <input type="hidden" name="snapToken" id="snap-token" value="">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-dismiss="modal">Close</button>
                    <button type="button" id="pay-button" class="btn btn-outline-primary">Bayar</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Include Snap.js Sandbox -->
<script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="SB-Mid-client-zGJ37RCxQregac9y"></script>

<script type="text/javascript">
    document.getElementById('pay-button').addEventListener('click', function (e) {
        e.preventDefault();

        // Mengambil Snap token dari input hidden
        var snapToken = document.getElementById('snap-token').value;

        // Pastikan snapToken ada dan valid
        if (snapToken) {
            // Menggunakan Snap.js untuk lingkungan sandbox
            window.snap.pay(snapToken, {
                onSuccess: function (result) {
                    console.log("Payment success!", result);  // Mencetak log ke console
                    alert("Pembayaran berhasil!");  // Menampilkan alert sukses
                    $.ajax({
                        url: '<?= base_url('Payment/update_membership') ?>',  // Endpoint untuk update membership
                        method: 'POST',
                        success: function (response) {
                            console.log("Membership status updated successfully!");
                        },
                        error: function (error) {
                            console.log("Failed to update membership status.", error);
                        }
                    });
                },
                onPending: function (result) {
                    alert("Menunggu pembayaran!");  // Menampilkan alert jika pembayaran pending
                },
                onError: function (result) {
                    alert("Pembayaran gagal!");  // Menampilkan alert jika pembayaran gagal
                },
                onClose: function () {
                    alert('Anda menutup popup tanpa menyelesaikan pembayaran');  // Menampilkan alert jika popup ditutup
                }
            });
        } else {

        }
    });

    // Mendapatkan Snap token dari server saat modal terbuka
    $('#membershipModal').on('show.bs.modal', function (e) {
        $.ajax({
            url: '<?= base_url('Payment/create_transaction') ?>',
            method: 'POST',
            success: function (data) {
                var token = JSON.parse(data).token;
                document.getElementById('snap-token').value = token;
                console.log(token);
            },
            error: function (err) {
                console.error("Gagal mendapatkan Snap token", err);
                alert("Gagal mendapatkan Snap token.");
            }
        });
    });
</script>




<!--/end of Modal Daftar -->
<!-- Modal HTML -->
<div class="modal fade" id="pesanModal" tabindex="-1" role="dialog" aria-labelledby="pesanModalLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="pesanModalLabel">Informasi</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <?= $this->session->flashdata('pesan'); ?>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" data-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
<script>
    $(document).ready(function () {
        <?php if ($this->session->flashdata('pesan')): ?>
            $('#pesanModal').modal('show');
        <?php endif; ?>
    });
</script>