<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Cart extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('ModelUser');
    
        require_once APPPATH . 'libraries/midtrans-php-master/Midtrans.php';

        // Set konfigurasi Midtrans
        \Midtrans\Config::$serverKey = 'SB-Mid-server-29FYM0W3zij1JADsdW2hTgVD';
        \Midtrans\Config::$isProduction = false; // Set ke true untuk lingkungan produksi
        \Midtrans\Config::$isSanitized = true;
        \Midtrans\Config::$is3ds = true;
    }
    

    // Tambahkan produk ke keranjang
    public function add() {
        // Cek apakah pengguna sudah login
        if (!$this->session->userdata('email')) {
            // Set flash message
            $this->session->set_flashdata('message', 'Silakan login terlebih dahulu untuk menambahkan produk ke keranjang.');
            // Arahkan ke halaman sebelumnya
            redirect($_SERVER['HTTP_REFERER']);
            return; // Menghentikan eksekusi lebih lanjut
        }
    
        // Ambil data dari POST
        $id_produk = $this->input->post('id_produk');
        $nama_produk = $this->input->post('nama_produk');
        $harga = $this->input->post('harga');
    
        // Cek apakah produk valid
        if ($id_produk && $nama_produk && $harga) {
            // Ambil item keranjang yang sudah ada
            $cart_items = $this->cart->contents();
            $found = false;
    
            // Cek apakah produk sudah ada di keranjang
            foreach ($cart_items as $item) {
                if ($item['id'] == $id_produk) {
                    // Jika produk sudah ada di keranjang, update qty
                    $new_qty = $item['qty'] + 1;
                    $data = array(
                        'rowid' => $item['rowid'],
                        'qty'   => $new_qty
                    );
                    $this->cart->update($data);
                    $found = true;
                    break;
                }
            }
    
            // Jika produk belum ada di keranjang, tambahkan produk baru
            if (!$found) {
                $data = array(
                    'id'    => $id_produk,
                    'qty'   => 1,
                    'price' => $harga,
                    'name'  => $nama_produk
                );
                $this->cart->insert($data);
            }
        }
    
        // Arahkan ke halaman aktif
        redirect($_SERVER['HTTP_REFERER']);
    }

    // Tampilkan isi keranjang
    public function view() {
        $user = $this->ModelUser->cekData(['email' => $this->session->userdata('email')])->row_array();
    
        if ($user) {
            $data = [
                'image' => $user['image'],
                'user' => $user['nama'],
                'email' => $user['email'],
                'tanggal_input' => $user['tanggal_input'],
                'user_image' => $user['image'],
                'cart_items' => $this->cart->contents(),
            ];
        } else {
            $data = [
                'user' => 'Pengunjung',
                'user_image' => 'assets/img/profile/default.jpg', // Path gambar default
                'cart_items' => $this->cart->contents(),
            ];
        }
        $data['total'] = $this->cart->total();
        // Load views
        $this->load->view('templates/not-home/header', $data);
        $this->load->view('keranjang/view', $data);
        $this->load->view('templates/templates-user/modal');
    }

    // Hapus produk dari keranjang
    public function remove($rowid) {
        $this->cart->remove($rowid);
        redirect('cart/view');
    }

    // Checkout
    public function checkout() {
        try {
            // Ambil email pengguna dari sesi
            $email = $this->session->userdata('email');
            if (!$email) {
                throw new Exception('Email tidak ditemukan di sesi.');
            }
    
            // Cek apakah pengguna ada di database
            $user = $this->ModelUser->cekData(['email' => $email])->row_array();
            if (!$user) {
                throw new Exception('Pengguna tidak ditemukan.');
            }
    
            // Ambil data keranjang dari cart library
            $cart = $this->cart->contents(); // Ambil isi keranjang
            if (empty($cart)) {
                throw new Exception('Keranjang kosong.');
            }
    
            // Ambil total harga dari keranjang
            $total = $this->cart->total(); // Dapatkan total harga dari cart
    
            // Data transaksi untuk Midtrans
            $transaction_data = array(
                'transaction_details' => array(
                    'order_id' => uniqid(), // ID pesanan unik
                    'gross_amount' => $total, // Total pembayaran
                ),
                'customer_details' => array(
                    'first_name' => $user['nama'],
                    'email' => $user['email'],
                    'phone' => $user['no_tlp'],
                ),
                'items' => []
            );
    
            // Tambahkan setiap item dalam keranjang ke dalam data transaksi
            foreach ($cart as $item) {
                $transaction_data['items'][] = array(
                    'id' => $item['id'],
                    'price' => $item['price'],
                    'quantity' => $item['qty'],
                    'name' => $item['name'],
                );
            }
    
            // Simpan data transaksi untuk debugging
            file_put_contents(APPPATH . 'logs/params_cart_debug.txt', print_r($transaction_data, true));
    
            // Dapatkan Snap Token dari Midtrans
            // Mendapatkan Snap Token
            $snapToken = \Midtrans\Snap::getSnapToken($transaction_data);
            echo json_encode(array('token' => $snapToken));
    
        } catch (Exception $e) {
            // Log error yang lebih rinci
            log_message('error', 'Error in create_transaction: ' . $e->getMessage());
    
            // Menampilkan error message dalam format JSON
            echo json_encode(array('error' => $e->getMessage()));
        }
    }
    
    
    public function destroy()
{
    // Menghancurkan keranjang belanja
    $this->cart->destroy();

    // Mengembalikan response JSON
    return $this->response->setJSON(['success' => true]);
}

    
}
