<?php if (!defined('BASEPATH')) exit('No Direct Script Access Allowed');
class Publikasi extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
    }
   
    public function index(){
        // Ambil data buku dan produk
        $data = [
            'judul' => "publikasi",
            'buku' => $this->ModelBuku->getBuku()->result(), // Mengambil data buku
            
        ];
    
        // Ambil data pengguna berdasarkan email di session
        if ($this->session->userdata('email')) {
            $user = $this->ModelUser->cekData(['email' => $this->session->userdata('email')])->row_array();
    
            // Masukkan informasi pengguna ke dalam $data
            $data['user'] = $user['nama'];
            $data['user_image'] = $user['image'];
            $data['email'] = $user['email'];
            $data['tanggal_input'] = $user['tanggal_input'];
    
        } else {
            // Data default untuk pengguna yang belum login
            $data['user'] = 'Pengunjung';
            $data['user_image'] = 'assets/img/profile/default.jpg'; // Gambar default
            $data['email'] = '';
            $data['tanggal_input'] = '';
        }
    
        // Load view dengan data yang sudah disiapkan
        $this->load->view('templates/not-home/header', $data);
        $this->load->view('publikasi/index', $data);
        $this->load->view('templates/templates-user/modal');
    }
    
}