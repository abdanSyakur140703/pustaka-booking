<?php if (!defined('BASEPATH')) exit('No Direct Script Access Allowed');
class Berita extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model('ModelBerita'); // Pastikan model diload di sini
        $this->load->model('ModelUser');  // Jika diperlukan untuk user
        $this->load->library('session'); // Pastikan session diload
    }
   
    public function index(){
        // Ambil data buku dan produk
        $data = [
            'judul' => "berita",
            'berita' => $this->ModelBerita->getBerita()->result(), // Mengambil data buku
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
        $this->load->view('berita/index', $data);
        $this->load->view('templates/templates-user/modal');
    }
    public function tambahBerita()
{
    $data['judul'] = 'Tambah Berita';
    $data['user'] = $this->ModelUser->cekData(['email' => $this->session->userdata('email')])->row_array();
    $data['berita'] = $this->ModelBerita->getBerita()->result_array();

    // Validasi form
    $this->form_validation->set_rules('judul_berita', 'Judul Berita', 'required|min_length[3]', [
        'required' => 'Judul berita harus diisi',
        'min_length' => 'Judul berita terlalu pendek'
    ]);
    $this->form_validation->set_rules('konten', 'Konten', 'required|min_length[5]', [
        'required' => 'Konten harus diisi',
        'min_length' => 'Konten terlalu pendek'
    ]);
    $this->form_validation->set_rules('tanggal_terbit', 'Tanggal terbit', 'required', [
        'required' => 'Tanggal terbit harus diisi'
    ]);
    $this->form_validation->set_rules('penulis', 'Penulis', 'required|min_length[3]', [
        'required' => 'Penulis harus diisi',
        'min_length' => 'Penulis terlalu pendek'
    ]);

    if ($this->form_validation->run() == false) {
        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('templates/topbar', $data);
        $this->load->view('berita/admin', $data);
        $this->load->view('templates/footer');
    } else {
        // Path untuk upload gambar
        $upload_image_path = './assets/img/berita/';

        // Pastikan direktori upload ada
        if (!is_dir($upload_image_path)) {
            mkdir($upload_image_path, 0777, true);
        }

        // Konfigurasi upload gambar
        $config = [
            'upload_path' => $upload_image_path,
            'allowed_types' => 'jpg|png|jpeg',
            'max_size' => 2048,
            'file_name' => 'berita_' . time()
        ];

        // Inisialisasi ulang library upload
        $this->load->library('upload');
        $this->upload->initialize($config);

        $image_file = '';
        if ($this->upload->do_upload('image')) { // Perhatikan input name: 'image'
            $image_file = $this->upload->data('file_name');
        } else {
            log_message('error', 'Gagal upload gambar: ' . $this->upload->display_errors());
        }

        // Data untuk disimpan ke database
        $data_berita = [
            'judul_berita' => $this->input->post('judul_berita', true),
            'konten' => $this->input->post('konten', true),
            'tanggal_terbit' => $this->input->post('tanggal_terbit', true),
            'penulis' => $this->input->post('penulis', true),
            'gambar' => $image_file
        ];

        // Simpan ke database
        if ($this->ModelBerita->simpanBerita($data_berita)) {
            $this->session->set_flashdata('pesan', 'Data berita berhasil ditambahkan.');
        } else {
            $this->session->set_flashdata('error', 'Data berita gagal disimpan.');
        }

        redirect('berita/tambahBerita');
    }
}

public function hapusBerita()
    {
        $where = ['id_berita' => $this->uri->segment(3)];
        $this->ModelBerita->hapusBerita($where);
        redirect('berita/tambahBerita');
    }

public function detailBerita()
{
    $id = $this->uri->segment(3); // Ambil ID event dari URL
    
    $berita = $this->ModelBerita->joinKategoriBerita(['news.id_berita' => $id])->result();
    // Set default data  
    $data['user'] = "Pengunjung";
    $data['title'] = "Detail Berita";

    // Ambil detail event
    foreach ($berita as $fields) {
        $data['judul_berita'] = $fields->judul_berita;
        $data['konten'] = $fields->konten;
        $data['tanggal_terbit'] = $fields->tanggal_terbit;
        $data['penulis'] = $fields->penulis;
        $data['gambar'] = $fields->gambar;
        $data['id_berita'] = $id;
    }
    // Cek apakah pengguna sudah login
    if ($this->session->userdata('email')) {
        $user = $this->ModelUser->cekData(['email' => $this->session->userdata('email')])->row_array();

        $data['user'] = $user['nama'];
        $data['user_image'] = $user['image']; // Ambil gambar pengguna yang sudah login

        // Load view untuk pengguna yang login
        $this->load->view('templates/not-home/header', $data);
        $this->load->view('berita/detail-berita', $data);
        $this->load->view('templates/templates-user/modal');
    } else {
        // Data untuk pengguna yang belum login
        $data['user'] = 'Pengunjung';
        $data['user_image'] = 'assets/img/profile/default.jpg'; // Path gambar default

        // Load view untuk pengguna yang belum login
        $this->load->view('templates/not-home/header', $data);
        $this->load->view('berita/detail-berita', $data);
        $this->load->view('templates/templates-user/modal');
    }
}
}