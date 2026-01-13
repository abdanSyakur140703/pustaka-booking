<?php
class Matakuliah extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

    }
    public function index()
    {
        $data['judul'] = 'Profil Saya';
        $user = $this->ModelUser->cekData(['email' => $this->session->userdata('email')])->row_array();

        $data = [
            'image' => $user['image'],
            'user' => $user['nama'],
            'email' => $user['email'],
            'tanggal_input' => $user['tanggal_input'],
        ];

        if ($this->session->userdata('email')) {
            $user = $this->ModelUser->cekData(['email' => $this->session->userdata('email')])->row_array();

            $data['user'] = $user['nama'];
            $data['user_image'] = $user['image']; // Ambil gambar pengguna

            $this->load->view('templates/not-home/header', $data);
            $data['materi_kuliah'] = $this->ModelMateri->getAllMateri(); // Ambil data dari ModelMateri
            $this->load->view('mataKuliah/index', $data);
            $this->load->view('templates/templates-user/modal');
        } else {
            $data['user'] = 'Pengunjung';
            $data['user_image'] = 'assets/img/profile/default.jpg'; // Anda bisa memberikan path gambar default jika belum login
            $this->load->view('templates/not-home/header', $data);
            $data['materi_kuliah'] = $this->ModelMateri->getAllMateri(); // Ambil data dari ModelMateri
            $this->load->view('mataKuliah/index', $data);
            $this->load->view('templates/templates-user/modal');
        }
    }

    public function materi()
    {
        $data['judul'] = 'Data Materi';
        $data['user'] = $this->ModelUser->cekData(['email' => $this->session->userdata('email')])->row_array();
        $data['materi'] = $this->ModelMateri->getMateri()->result_array();

        // Validasi form
        $this->form_validation->set_rules('judul_materi', 'Judul Materi', 'required|min_length[3]', [
            'required' => 'Judul Materi harus diisi',
            'min_length' => 'Judul Materi terlalu pendek'
        ]);
        $this->form_validation->set_rules('deskripsi', 'Deskripsi', 'required|min_length[3]', [
            'required' => 'deskripsi harus diisi',
            'min_length' => 'deskripsi terlalu pendek'
        ]);

        // Jika form validation gagal
        if ($this->form_validation->run() == false) {
            $this->load->view('templates/header', $data);
            $this->load->view('templates/sidebar', $data);
            $this->load->view('templates/topbar', $data);
            $this->load->view('mataKuliah/materi', $data);
            $this->load->view('templates/footer');
        } else {


            // Konfigurasi untuk PDF
            $config_file['upload_path'] = './assets/materi/';
            $config_file['allowed_types'] = '*';
            $config_file['max_size'] = 0; // 0 berarti tidak ada batasan ukuran
            $config_file['file_name'] = 'file_' . time();

            // Inisialisasi ulang library upload dengan konfigurasi untuk PDF
            $this->upload->initialize($config_file);

            if ($this->upload->do_upload('file_materi')) {
                $pdf_data = $this->upload->data();
                $file_materi = $pdf_data['file_name'];
            } else {
                $file_materi = '';
            }

            // Simpan data ke database
            $data = [
                'judul_materi' => $this->input->post('judul_materi', true),
                'file_materi' => $file_materi, // Simpan nama file PDF
                'deskripsi' => $this->input->post('deskripsi', true), // Tambahkan ini
            ];

            $this->ModelMateri->simpanMateri($data);
            redirect('mataKuliah/materi');
        }
    }
    public function hapusMateri()
    {
        $where = ['id_materi' => $this->uri->segment(3)];
        $this->ModelMateri->hapusMateri($where);
        redirect('mataKuliah/materi');
    }
}
