<?php if (!defined('BASEPATH')) exit('No Direct Script Access Allowed');
class Events extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model('ModelEvent'); // Pastikan model diload di sini
        $this->load->model('ModelUser');  // Jika diperlukan untuk user
        $this->load->library('session'); // Pastikan session diload
    }
   
    public function index(){
        // Ambil data buku dan produk
        $data = [
            'judul' => "event",
            'events' => $this->ModelEvent->getEvent()->result(), // Mengambil data buku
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
        $this->load->view('events/index', $data);
        $this->load->view('templates/templates-user/modal');
    }
    public function tambahEvent()
{
    $data['judul'] = 'Tambah Event';
    $data['user'] = $this->ModelUser->cekData(['email' => $this->session->userdata('email')])->row_array();
    $data['events'] = $this->ModelEvent->getEvent()->result_array();

    // Validasi form
    $this->form_validation->set_rules('judul_event', 'Judul Event', 'required|min_length[3]', [
        'required' => 'Judul Event harus diisi',
        'min_length' => 'Judul Event terlalu pendek'
    ]);
    $this->form_validation->set_rules('deskripsi', 'Deskripsi', 'required|min_length[5]', [
        'required' => 'Deskripsi harus diisi',
        'min_length' => 'Deskripsi terlalu pendek'
    ]);
    $this->form_validation->set_rules('tanggal_event', 'Tanggal Event', 'required', [
        'required' => 'Tanggal Event harus diisi'
    ]);
    $this->form_validation->set_rules('waktu_event', 'Waktu Event', 'required', [
        'required' => 'Waktu Event harus diisi'
    ]);
    $this->form_validation->set_rules('lokasi', 'Lokasi Event', 'required|min_length[3]', [
        'required' => 'Lokasi Event harus diisi',
        'min_length' => 'Lokasi Event terlalu pendek'
    ]);

    if ($this->form_validation->run() == false) {
        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('templates/topbar', $data);
        $this->load->view('events/admin', $data);
        $this->load->view('templates/footer');
    } else {
        // Path untuk upload gambar
        $upload_image_path = './assets/img/events/';

        // Pastikan direktori upload ada
        if (!is_dir($upload_image_path)) {
            mkdir($upload_image_path, 0777, true);
        }

        // Konfigurasi upload gambar
        $config = [
            'upload_path' => $upload_image_path,
            'allowed_types' => 'jpg|png|jpeg',
            'max_size' => 2048,
            'file_name' => 'event_' . time()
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
        $data_event = [
            'judul_event' => $this->input->post('judul_event', true),
            'deskripsi' => $this->input->post('deskripsi', true),
            'tanggal_event' => $this->input->post('tanggal_event', true),
            'waktu_event' => $this->input->post('waktu_event', true),
            'lokasi' => $this->input->post('lokasi', true),
            'gambar' => $image_file
        ];

        // Simpan ke database
        if ($this->ModelEvent->simpanEvent($data_event)) {
            $this->session->set_flashdata('pesan', 'Data event berhasil ditambahkan.');
        } else {
            $this->session->set_flashdata('error', 'Data event gagal disimpan.');
        }

        redirect('events/tambahEvent');
    }
}

public function hapusEvent()
    {
        $where = ['id_event' => $this->uri->segment(3)];
        $this->ModelEvent->hapusEvent($where);
        redirect('events/tambahEvent');
    }

        public function detailEvent()
{
    $id = $this->uri->segment(3); // Ambil ID event dari URL
    $event = $this->ModelEvent->joinKategoriEvent(['events.id_event' => $id])->result();

    // Set default data  
    $data['user'] = "Pengunjung";
    $data['title'] = "Detail Event";

    // Ambil detail event
    foreach ($event as $fields) {
        $data['judul_event'] = $fields->judul_event;
        $data['deskripsi'] = $fields->deskripsi;
        $data['tanggal_event'] = $fields->tanggal_event;
        $data['waktu_event'] = $fields->waktu_event;
        $data['lokasi'] = $fields->lokasi;
        $data['gambar'] = $fields->gambar;
        $data['id_event'] = $id;
    }

    // Cek apakah pengguna sudah login
    if ($this->session->userdata('email')) {
        $user = $this->ModelUser->cekData(['email' => $this->session->userdata('email')])->row_array();

        $data['user'] = $user['nama'];
        $data['user_image'] = $user['image']; // Ambil gambar pengguna yang sudah login

        // Load view untuk pengguna yang login
        $this->load->view('templates/not-home/header', $data);
        $this->load->view('events/detail-event', $data);
        $this->load->view('templates/templates-user/modal');
    } else {
        // Data untuk pengguna yang belum login
        $data['user'] = 'Pengunjung';
        $data['user_image'] = 'assets/img/profile/default.jpg'; // Path gambar default

        // Load view untuk pengguna yang belum login
        $this->load->view('templates/not-home/header', $data);
        $this->load->view('events/detail-event', $data);
        $this->load->view('templates/templates-user/modal');
    }
}

}