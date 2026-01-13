<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Payment extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('ModelMembership'); // Memuat model
        require_once APPPATH . 'libraries/midtrans-php-master/Midtrans.php';

        // Set konfigurasi Midtrans
        \Midtrans\Config::$serverKey = 'SB-Mid-server-29FYM0W3zij1JADsdW2hTgVD';
        \Midtrans\Config::$isProduction = false; // Set ke true untuk lingkungan produksi
        \Midtrans\Config::$isSanitized = true;
        \Midtrans\Config::$is3ds = true;
    }

    public function create_transaction() {
        try {
            // Mengambil data pengguna berdasarkan email yang tersimpan di sesi
            $email = $this->session->userdata('email');
            if (!$email) {
                throw new Exception('Email tidak ditemukan di sesi.');
            }
    
            $user = $this->ModelUser->cekData(['email' => $email])->row_array();
            if (!$user) {
                throw new Exception('Pengguna tidak ditemukan.');
            }
    
            // Mengambil harga dari model
            $harga = $this->ModelMembership->get_membership_price();
            if (!$harga) {
                throw new Exception('Harga membership tidak ditemukan.');
            }
    
            // Mengisi parameter transaksi
            $params = array(
                'transaction_details' => array(
                    'order_id' => uniqid(),
                    'gross_amount' => $harga,
                ),
                'customer_details' => array(
                    'first_name' => $user['nama'],
                    'email' => $user['email'],
                    'phone' => $user['no_tlp'],
                ),
            );
    
            // Menulis parameter transaksi ke log untuk debugging
            file_put_contents(APPPATH . 'logs/params_debug.txt', print_r($params, true));
            
            // Mendapatkan Snap Token
            $snapToken = \Midtrans\Snap::getSnapToken($params);
            echo json_encode(array('token' => $snapToken));
    
        } catch (Exception $e) {
            // Log error yang lebih rinci
            log_message('error', 'Error in create_transaction: ' . $e->getMessage());
    
            // Menampilkan error message dalam format JSON
            echo json_encode(array('error' => $e->getMessage()));
        }
    }
    
    
    public function update_membership()
{
    // Get the user ID from the session
    $email = $this->session->userdata('email');

    // Check if the user ID is valid
    if ($email) {
        // Set the new membership status
        $this->db->set('membership', 1);
        $this->db->where('email', $email);
        $this->db->update('user');

        // Set a success message
        $this->session->set_flashdata('pesan', '<div class="alert alert-success alert-message" role="alert">Membership berhasil diperbarui</div>');
        // Redirect back to the user page or wherever appropriate
        
    } else {
        // Handle the error if the user ID is not valid
        $this->session->set_flashdata('pesan', '<div class="alert alert-danger alert-message" role="alert">Gagal memperbarui membership. Silakan coba lagi.</div>');
       
    }
}

    
    
    
    
    
    
}

