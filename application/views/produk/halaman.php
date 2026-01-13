<script type="text/javascript" src="https://app.sandbox.midtrans.com/snap/snap.js"
    data-client-key="SB-Mid-client-zGJ37RCxQregac9y"></script>
<main>
    <!-- Begin Page Content -->
    <div class="page-title dark-background">
        <div class="container d-lg-flex justify-content-between align-items-center">
            <h1 class="mb-2 mb-lg-0">Online Shop</h1>
            <nav class="breadcrumbs">
                <ol>
                    <li>Home</li>
                    <li class="current">Online Shop</li>
                </ol>
            </nav>
        </div>
    </div><!-- End Page Title -->
    <h2>Online Shop</h2>
    <div class="container section-title">
        <p>Temukan berbagai buku, jurnal, dan produk lain yang tersedia untuk mendukung pembelajaran Anda. Jelajahi
            koleksi kami dan dapatkan yang terbaik untuk kebutuhan akademik Anda.</p>
    </div><!-- End Section Title -->
    <div class="container" data-aos-delay="100">
        <div class="row gy-4">
            <?php if ($this->session->flashdata('message')): ?>
                <div class="alert alert-warning">
                    <?= $this->session->flashdata('message'); ?>
                </div>
            <?php endif; ?>
            <?php
            $limited_products = $produk;
            foreach ($limited_products as $item) { ?>
                <div class="col-lg-4 col-md-6">
                    <div class="product-item"
                        style="border: 1px solid #ddd; border-radius: 5px; padding: 15px; text-align: center;">
                        <img src="<?= base_url(); ?>assets/img/upload/<?= $item->image; ?>" class="img-fluid"
                            alt="<?= $item->nama_produk; ?>" style="width: 150px; height: 150px; object-fit: cover;">
                        <div class="product-info">
                            <h4
                                style="margin: 10px 0; font-size: 1.2em; height: 50px; overflow: hidden; text-overflow: ellipsis; display: block; white-space: nowrap;">
                                <?= $item->nama_produk; ?>
                            </h4>
                            <span class="price" style="font-weight: bold; color: #007bff; font-size: 1.2em;">Rp
                                <?= number_format($item->harga, 0, ',', '.'); ?></span>
                        </div>
                        <!-- Tombol Beli Sekarang -->
                        <form action="javascript:void(0);" method="post" id="buyForm_<?= $item->id; ?>">
                            <input type="hidden" name="id_produk" value="<?= $item->id; ?>">
                            <input type="hidden" name="nama_produk" value="<?= $item->nama_produk; ?>">
                            <input type="hidden" name="harga" value="<?= $item->harga; ?>">
                            <input type="hidden" name="quantity" value="1">
                            <button type="button" class="btn btn-success btn-block mt-2 pay-button"
                                data-id-produk="<?= $item->id; ?>" data-nama-produk="<?= $item->nama_produk; ?>"
                                data-harga="<?= $item->harga; ?>">Beli Sekarang</button>
                        </form>
                        <!-- Tombol detail tetap sama -->
                        <a class="btn btn-success btn-block mt-2"
                            href="<?= base_url('produk/detailProduk/' . $item->id); ?>">
                            <i class="bi bi-zoom-in">detail</i>
                        </a>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>
    <!-- End of Main Content -->
</main>
<!-- Hidden Snap Token Input -->
<input type="hidden" id="snap-token" value="">
<script>
    // Ambil semua tombol dengan kelas 'pay-button'
    const payButtons = document.querySelectorAll('.pay-button');
    // Tambahkan event listener untuk setiap tombol
    payButtons.forEach(button => {
        button.addEventListener('click', function () {
            // Ambil data dari atribut tombol
            const id = this.getAttribute('data-id-produk');
            const nama_produk = this.getAttribute('data-nama-produk');
            const harga = this.getAttribute('data-harga');
            const quantity = 1;
            console.log("Mengirim data ke server:");
            console.log({
                id_produk: id,
                nama_produk: nama_produk,
                harga: harga,
                quantity: quantity
            });
            fetch('<?= site_url('Produk/checkout') ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    id_produk: id,
                    nama_produk: nama_produk,
                    harga: harga,
                    quantity: quantity
                })
            })
                .then(response => response.json())
                .then(data => {
                    console.log("Respons dari server:");
                    console.log(data);
                    if (data.token) {
                        // Jika token berhasil didapat, panggil Snap JS
                        snap.pay(data.token, {
                            onSuccess: function (result) {
                                console.log('Pembayaran sukses:', result);

                                // simpan order_id / transaction_id
                                fetch("<?= site_url('Produk/paymentSuccess') ?>", {
                                    method: "POST",
                                    headers: {
                                        "Content-Type": "application/json"
                                    },
                                    body: JSON.stringify({
                                        order_id: result.order_id,
                                        transaction_status: result.transaction_status,
                                        id_produk: id
                                    })
                                })
                                    .then(res => res.json())
                                    .then(res => {
                                        if (res.status === 'ok') {
                                            window.location.href = "<?= site_url('produk/download/') ?>" + id;
                                        } else {
                                            alert('Pembayaran belum valid');
                                        }
                                    });
                            }

                        });
                    } else {
                        console.error('Gagal mendapatkan token pembayaran:', data.error);
                        alert('Gagal mendapatkan token pembayaran. Cek console.');
                    }
                })
                .catch(error => {
                    console.error('Error saat menghubungi server:', error);
                    alert('Terjadi kesalahan, cek console browser.');
                });

        });
    });
</script>