<?php
class Home extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
    }
    public function index()
{
    $data = [
        'judul' => "Katalog Buku",
        'buku' => $this->ModelBuku->getBuku()->result(),
        'produk' => $this->ModelProduk->getProduk(),
    ];

    if ($this->session->userdata('email')) {
        $user = $this->ModelUser->cekData(['email' => $this->session->userdata('email')])->row_array();
        $data['user'] = $user['nama'];
        $data['user_image'] = $user['image'];
        $data['email'] = $user['email'];
        $data['no_tlp'] = $user['no_tlp'];
    } else {
        $data['user'] = 'Pengunjung';
        $data['user_image'] = 'assets/img/profile/default.jpg';
        $data['email'] = null;
        $data['no_tlp'] = null;
    }

    // Jika request dari aplikasi mobile (API), kembalikan dalam format JSON
    if ($this->input->is_ajax_request()) {
        echo json_encode($data);
    } else {
        // Jika request dari web browser, gunakan view biasa
        $this->load->view('templates/templates-user/header', $data);
        $this->load->view('index', $data);
        $this->load->view('templates/templates-user/modal');
    }
}




    public function detailBuku()
        {
            $id = $this->uri->segment(3);
            $buku = $this->ModelBuku->joinKategoriBuku(['buku.id' => $id])->result();
    
            $data['user'] = "Pengunjung";
            $data['title'] = "Detail Buku";
    
            foreach ($buku as $fields) {
                $data['judul'] = $fields->judul_buku;
                $data['pengarang'] = $fields->pengarang;
                $data['penerbit'] = $fields->penerbit;
                $data['tahun'] = $fields->tahun_terbit;
                $data['isbn'] = $fields->isbn;
                $data['gambar'] = $fields->image;
                $data['deskripsi'] = $fields->deskripsi;
                $data['id'] = $id;
            }

            
            if ($this->session->userdata('email')) {
                $user = $this->ModelUser->cekData(['email' => $this->session->userdata('email')])->row_array();
        
                $data['user'] = $user['nama'];
                $data['user_image'] = $user['image']; // Ambil gambar pengguna
        
                $this->load->view('templates/not-home/header', $data);
                $this->load->view('buku/detail-buku', $data);
                $this->load->view('templates/templates-user/modal');            
            } else {
                $data['user'] = 'Pengunjung';
                $data['user_image'] = 'assets/img/profile/default.jpg'; // Anda bisa memberikan path gambar default jika belum login
                $this->load->view('templates/not-home/header', $data);
                $this->load->view('buku/detail-buku', $data);
                $this->load->view('templates/templates-user/modal');
            }        

        }
        public function getUserData()
{
    $email = $this->session->userdata('email'); // Ambil email dari session
    $data = $this->ModelUser->getUserByEmail($email)->row_array(); // Ambil data user dari model
    
    echo json_encode($data); // Kirim data dalam format JSON
}


}
