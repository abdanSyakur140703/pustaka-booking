<main style="@media (min-width: 1200px) {
    .header~main, .header~#footer {
        margin-left: 300px;
    }
}">
    <!-- Begin Page Content -->
    <div class="container section-title">
        <h2>Keranjang Belanja</h2>

        <?php if ($cart_items): ?>
        <table class="table">
            <thead>
                <tr>
                    <th>Produk</th>
                    <th>Harga</th>
                    <th>Jumlah</th>
                    <th>Total</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($cart_items as $item): ?>
                <tr>
                    <td><?= htmlspecialchars($item['name']); ?></td>
                    <td>Rp <?= number_format($item['price'], 0, ',', '.'); ?></td>
                    <td>
                        <span class="qty-display"><?= $item['qty']; ?></span>
                    </td>
                    <td>Rp <span class="subtotal" id="subtotal-<?= $item['rowid']; ?>"><?= number_format($item['subtotal'], 0, ',', '.'); ?></span></td>
                    <td>
                        <a href="<?= base_url('cart/remove/' . $item['rowid']); ?>" class="btn btn-sm btn-danger">Hapus</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="3"><strong>Total Keseluruhan</strong></td>
                    <td>Rp <span id="total"><?= number_format($total, 0, ',', '.'); ?></span></td>
                    <td>
                        <!-- Tombol Bayar -->
                        <button id="pay-button" class="btn btn-primary">Bayar</button>
                    </td>
                </tr>
            </tfoot>
        </table>
        <?php else: ?>
        <p>Keranjang Anda kosong.</p>
        <?php endif; ?>

        <!-- Tombol Kembali -->
        <a href="<?= base_url('produk/halaman'); ?>" class="btn btn-secondary">Kembali</a>

    </div>

    <!-- Vendor JS Files -->
    <script src="<?= base_url('assets/'); ?>vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="<?= base_url('assets/'); ?>vendor/php-email-form/validate.js"></script>
    <script src="<?= base_url('assets/'); ?>vendor/aos/aos.js"></script>
    <script src="<?= base_url('assets/'); ?>vendor/typed.js/typed.umd.js"></script>
    <script src="<?= base_url('assets/'); ?>vendor/purecounter/purecounter_vanilla.js"></script>
    <script src="<?= base_url('assets/'); ?>vendor/waypoints/noframework.waypoints.js"></script>
    <script src="<?= base_url('assets/'); ?>vendor/glightbox/js/glightbox.min.js"></script>
    <script src="<?= base_url('assets/'); ?>vendor/imagesloaded/imagesloaded.pkgd.min.js"></script>
    <script src="<?= base_url('assets/'); ?>vendor/isotope-layout/isotope.pkgd.min.js"></script>
    <script src="<?= base_url('assets/'); ?>vendor/swiper/swiper-bundle.min.js"></script>

    <!-- Main JS File -->
    <script src="<?= base_url('assets/'); ?>js/main.js"></script>

    <!-- JavaScript untuk Mengupdate Total Keseluruhan -->
    <script>
    function updateTotal() {
        let total = 0;

        // Loop melalui semua elemen subtotal dan tambahkan ke total
        document.querySelectorAll('.subtotal').forEach(function(subtotalElement) {
            total += parseFloat(subtotalElement.innerText.replace(/\./g, '').replace(/,/g, '.'));
        });

        // Update total keseluruhan di elemen dengan id "total"
        document.getElementById('total').innerText = new Intl.NumberFormat('id-ID', { style: 'decimal', minimumFractionDigits: 0 }).format(total);
    }

    // Inisialisasi total saat pertama kali halaman dimuat
    window.onload = function() {
        updateTotal();
    }

    // Fungsi untuk memproses pembayaran
    document.getElementById('pay-button').onclick = function () {
        // Mengambil token dari server
        fetch('<?= base_url('cart/checkout'); ?>')
            .then(response => response.json())
            .then(data => {
                if (data.token) {  // Perbaikan di sini
                    // Memanggil modal pembayaran Midtrans
                    snap.pay(data.token, {
                        onSuccess: function(result) {
                            // Menghancurkan keranjang belanja
                            fetch('<?= base_url('cart/destroy'); ?>', {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json'
                                }
                            }).then(response => response.json())
                              .then(destroyData => {
                                  // Menampilkan pesan sukses
                                  alert('Transaksi sukses! Terima kasih telah berbelanja.');
                                  // Redirect atau update UI sesuai kebutuhan
                                  window.location.href = '<?= base_url('produk/halaman'); ?>';
                              }).catch(err => {
                                  console.error('Error menghancurkan keranjang:', err);
                              });
                        },
                        onPending: function(result) {
                            alert('Pembayaran sedang diproses.');
                        },
                        onError: function(result) {
                            alert('Pembayaran gagal. Silakan coba lagi.');
                            console.error('Pembayaran gagal:', result);
                        }
                    });
                } else {
                    console.error('Snap token tidak ditemukan:', data);
                }
            })
            .catch(error => {
                console.error('Error:', error);
            });
    };
    </script>

    <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="SB-Mid-client-zGJ37RCxQregac9y"></script> <!-- Ganti dengan Client Key Anda -->
</main>
