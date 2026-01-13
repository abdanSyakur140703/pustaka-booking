<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Buku extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        // Muat library upload
        $this->load->library('upload');
    }

    //manajemen Buku
    public function index()
    {
        $data['judul'] = 'Data Buku';
        $data['user'] = $this->ModelUser->cekData(['email' => $this->session->userdata('email')])->row_array();
        $data['buku'] = $this->ModelBuku->getBuku()->result_array();

        // Validasi form
        $this->form_validation->set_rules('judul_buku', 'Judul Buku', 'required|min_length[3]', [
            'required' => 'Judul Buku harus diisi',
            'min_length' => 'Judul buku terlalu pendek'
        ]);
        $this->form_validation->set_rules('pengarang', 'Nama Pengarang', 'required|min_length[3]', [
            'required' => 'Nama pengarang harus diisi',
            'min_length' => 'Nama pengarang terlalu pendek'
        ]);
        $this->form_validation->set_rules('penerbit', 'Nama Penerbit', 'required|min_length[3]', [
            'required' => 'Nama penerbit harus diisi',
            'min_length' => 'Nama penerbit terlalu pendek'
        ]);
        $this->form_validation->set_rules('tahun', 'Tahun Terbit', 'required|exact_length[4]|numeric', [
            'required' => 'Tahun terbit harus diisi',
            'exact_length' => 'Tahun terbit harus 4 digit',
            'numeric' => 'Hanya boleh diisi angka'
        ]);
        $this->form_validation->set_rules('isbn', 'Nomor ISBN', 'required|numeric|min_length[10]|max_length[13]', [
            'required' => 'Nomor ISBN harus diisi',
            'numeric' => 'Hanya boleh diisi angka',
            'min_length' => 'Nomor ISBN minimal 10 digit',
            'max_length' => 'Nomor ISBN maksimal 13 digit'
        ]);

        if ($this->form_validation->run() == false) {
            $this->load->view('templates/header', $data);
            $this->load->view('templates/sidebar', $data);
            $this->load->view('templates/topbar', $data);
            $this->load->view('buku/index', $data);
            $this->load->view('templates/footer');
        } else {
            // Path untuk upload file
            $upload_image_path = './assets/img/upload/';
            $upload_pdf_path = './assets/pdf/';

            // Pastikan direktori upload ada
            if (!is_dir($upload_image_path)) {
                mkdir($upload_image_path, 0777, true);
            }
            if (!is_dir($upload_pdf_path)) {
                mkdir($upload_pdf_path, 0777, true);
            }

            // Konfigurasi upload gambar
            $config_image = [
                'upload_path' => $upload_image_path,
                'allowed_types' => 'jpg|png|jpeg',
                'max_size' => 2048,
                'file_name' => 'img_' . time()
            ];

            // Periksa apakah library sudah dimuat
            if (!isset($this->upload)) {
                $this->load->library('upload', $config_image);
            } else {
                $this->upload->initialize($config_image);
            }

            $image_file = '';
            if ($this->upload->do_upload('image')) {
                $image_file = $this->upload->data('file_name');
            } else {
                log_message('error', 'Gagal upload gambar: ' . $this->upload->display_errors());
            }

            // Konfigurasi upload PDF
            $config_pdf = [
                'upload_path' => $upload_pdf_path,
                'allowed_types' => 'pdf',
                'max_size' => 5120,
                'file_name' => 'pdf_' . time()
            ];

            if (!isset($this->upload)) {
                $this->load->library('upload', $config_pdf);
            } else {
                $this->upload->initialize($config_pdf);
            }

            $pdf_file = '';
            if ($this->upload->do_upload('pdf_file')) {
                $pdf_file = $this->upload->data('file_name');
            } else {
                log_message('error', 'Gagal upload PDF: ' . $this->upload->display_errors());
            }

            // Mendapatkan nilai is_exclusive
            $is_exclusive = $this->input->post('is_exclusive') ? 1 : 0;

            // Data untuk disimpan ke database
            $data_buku = [
                'judul_buku' => $this->input->post('judul_buku', true),
                'pengarang' => $this->input->post('pengarang', true),
                'penerbit' => $this->input->post('penerbit', true),
                'tahun_terbit' => $this->input->post('tahun', true),
                'isbn' => $this->input->post('isbn', true),
                'image' => $image_file,
                'pdf_file' => $pdf_file,
                'deskripsi' => $this->input->post('deskripsi', true),
                'is_exclusive' => $is_exclusive
            ];

            // Simpan ke database
            if ($this->ModelBuku->simpanBuku($data_buku)) {
                $this->session->set_flashdata('pesan', 'Data buku berhasil ditambahkan.');
            } else {
                $this->session->set_flashdata('error', 'Data buku gagal disimpan.');
            }

            redirect('buku');
        }
    }







    public function downloadPdf($id)
    {
        $this->load->model('ModelBuku');
        $this->load->model('ModelUser'); // Load model user untuk mendapatkan data user
        $buku = $this->ModelBuku->getBukuById($id);

        // Cek apakah buku ditemukan dan memiliki file PDF
        if ($buku && !empty($buku['pdf_file'])) {

            // Cek apakah buku eksklusif
            if ($buku['is_exclusive'] == 1) {
                // Cek apakah pengguna terdaftar
                if ($this->session->userdata('email')) {
                    $user = $this->ModelUser->cekData(['email' => $this->session->userdata('email')])->row_array();

                    // Cek apakah pengguna adalah admin atau memiliki membership
                    if ($user['role_id'] == 1 || $user['membership'] == 1) {
                        // Jika admin atau memiliki membership, izinkan unduhan
                        $this->load->helper('download');
                        $filePath = './assets/pdf/' . $buku['pdf_file'];
                        force_download($filePath, NULL);
                    } else {
                        // Jika bukan admin dan tidak memiliki membership
                        $this->session->set_flashdata('pesan', 'Anda tidak memiliki akses untuk mendownload PDF ini. Silakan upgrade membership Anda.');
                        redirect('home');
                    }
                } else {
                    // Jika pengguna tidak terdaftar (belum login)
                    $this->session->set_flashdata('pesan', 'Silakan login untuk mengunduh PDF ini.');
                    redirect('home');
                }
            } else {
                // Jika buku tidak eksklusif, izinkan unduhan untuk semua orang
                $this->load->helper('download');
                $filePath = './assets/pdf/' . $buku['pdf_file'];
                force_download($filePath, NULL);
            }
        } else {
            show_404();
        }
    }



    public function hapusBuku()
    {
        $where = ['id' => $this->uri->segment(3)];
        $this->ModelBuku->hapusBuku($where);
        redirect('buku');
    }

    public function updateBuku()
    {

        $data['judul'] = 'Ubah Data Buku';
        $data['user'] = $this->ModelUser->cekData(['email' => $this->session->userdata('email')])->row_array();
        $data['buku'] = $this->ModelBuku->bukuWhere(['id' => $this->uri->segment(3)])->result_array();
        $data['kategori'] = $this->ModelBuku->getKategori()->result_array();


        $this->form_validation->set_rules('judul_buku', 'Judul Buku', 'required|min_length[3]', [
            'required' => 'Judul Buku harus diisi',
            'min_length' => 'Judul buku terlalu pendek'
        ]);
        $this->form_validation->set_rules('pengarang', 'Nama Pengarang', 'required|min_length[3]', [
            'required' => 'Nama pengarang harus diisi',
            'min_length' => 'Nama pengarang terlalu pendek'
        ]);
        $this->form_validation->set_rules('penerbit', 'Nama Penerbit', 'required|min_length[3]', [
            'required' => 'Nama penerbit harus diisi',
            'min_length' => 'Nama penerbit terlalu pendek'
        ]);
        $this->form_validation->set_rules('tahun', 'Tahun Terbit', 'required|min_length[3]|max_length[4]|numeric', [
            'required' => 'Tahun terbit harus diisi',
            'min_length' => 'Tahun terbit terlalu pendek',
            'max_length' => 'Tahun terbit terlalu panjang',
            'numeric' => 'Hanya boleh diisi angka'
        ]);
        $this->form_validation->set_rules('isbn', 'Nomor ISBN', 'required|min_length[3]|numeric', [
            'required' => 'Nama ISBN harus diisi',
            'min_length' => 'Nama ISBN terlalu pendek',
            'numeric' => 'Yang anda masukan bukan angka'
        ]);
        $upload_path = realpath(APPPATH . '../assets/img/upload/');
        //konfigurasi sebelum gambar diupload
        $config['upload_path'] = './assets/img/upload/';
        $config['allowed_types'] = 'jpg|png|jpeg';
        $config['max_size'] = '3000';
        $config['max_width'] = '1024';
        $config['max_height'] = '1000';
        $config['file_name'] = 'img' . time();

        //memuat atau memanggil library upload
        $this->load->library('upload', $config);

        if ($this->form_validation->run() == false) {
            $this->load->view('templates/header', $data);
            $this->load->view('templates/sidebar', $data);
            $this->load->view('templates/topbar', $data);
            $this->load->view('buku/ubah_buku', $data);
            $this->load->view('templates/footer');
        } else {
            if ($this->upload->do_upload('image')) {
                $image = $this->upload->data();
                unlink('assets/img/upload/' . $this->input->post('old_pict', TRUE));
                $gambar = $image['file_name'];
            } else {
                $gambar = $this->input->post('old_pict', TRUE);
            }
            $config_pdf['upload_path'] = './assets/pdf/';
            $config_pdf['allowed_types'] = 'pdf';
            $config_pdf['max_size'] = 0; // 0 berarti tidak ada batasan ukuran
            $config_pdf['file_name'] = 'pdf_' . time();

            // Inisialisasi ulang library upload dengan konfigurasi untuk PDF
            $this->upload->initialize($config_pdf);

            if ($this->upload->do_upload('pdf_file')) {
                $pdf_data = $this->upload->data();
                unlink('assets/pdf/upload/' . $this->input->post('old_pdf', TRUE));
                $pdf_file = $pdf_data['file_name'];
            } else {
                $pdf_file = $this->input->post('old_pdf', TRUE);
            }
            $data = [
                'judul_buku' => $this->input->post('judul_buku', true),
                'pengarang' => $this->input->post('pengarang', true),
                'penerbit' => $this->input->post('penerbit', true),
                'tahun_terbit' => $this->input->post('tahun', true),
                'isbn' => $this->input->post('isbn', true),
                'image' => $gambar,
                'pdf_file' => $pdf_file
            ];

            $this->ModelBuku->updateBuku(['id' => $this->input->post('id')], $data);

            redirect('buku');
        }

    }

    //manajemen kategori
    public function kategori()
    {
        $data['judul'] = 'Kategori Buku';
        $data['user'] = $this->ModelUser->cekData(['email' => $this->session->userdata('email')])->row_array();
        $data['kategori'] = $this->ModelBuku->getKategori()->result_array();

        $this->form_validation->set_rules('kategori', 'Kategori', 'required', [
            'required' => 'Judul Buku harus diisi'
        ]);

        if ($this->form_validation->run() == false) {
            $this->load->view('templates/header', $data);
            $this->load->view('templates/sidebar', $data);
            $this->load->view('templates/topbar', $data);
            $this->load->view('buku/kategori', $data);
            $this->load->view('templates/footer');
        } else {
            $data = [
                'kategori' => $this->input->post('kategori', TRUE)
            ];

            $this->ModelBuku->simpanKategori($data);
            redirect('buku/kategori');
        }
    }

    public function ubahKategori()
    {
        $data['judul'] = 'Ubah Data Kategori';
        $data['user'] = $this->ModelUser->cekData(['email' => $this->session->userdata('email')])->row_array();
        $data['kategori'] = $this->ModelBuku->kategoriWhere(['id' => $this->uri->segment(3)])->result_array();


        $this->form_validation->set_rules('kategori', 'Nama Kategori', 'required|min_length[3]', [
            'required' => 'Nama Kategori harus diisi',
            'min_length' => 'Nama Kategori terlalu pendek'
        ]);

        if ($this->form_validation->run() == false) {
            $this->load->view('templates/header', $data);
            $this->load->view('templates/sidebar', $data);
            $this->load->view('templates/topbar', $data);
            $this->load->view('buku/ubah_kategori', $data);
            $this->load->view('templates/footer');
        } else {

            $data = [
                'kategori' => $this->input->post('kategori', true)
            ];

            $this->ModelBuku->updateKategori(['id' => $this->input->post('id')], $data);
            redirect('buku/kategori');
        }
    }

    public function hapusKategori()
    {
        $where = ['id' => $this->uri->segment(3)];
        $this->ModelBuku->hapusKategori($where);
        redirect('buku/kategori');
    }
}
