<?php if (!defined('BASEPATH'))
    exit('No Direct Script Access Allowed');
class Produk extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        require_once APPPATH . 'libraries/midtrans-php-master/Midtrans.php';
        $this->load->library('upload');

        // Set konfigurasi Midtrans
        \Midtrans\Config::$serverKey = 'SB-Mid-server-29FYM0W3zij1JADsdW2hTgVD';
        \Midtrans\Config::$isProduction = false; // Set ke true untuk lingkungan produksi
        \Midtrans\Config::$isSanitized = true;
        \Midtrans\Config::$is3ds = true;
    }
    public function index()
    {
        $data['judul'] = 'Data Produk';
        $data['user'] = $this->ModelUser
            ->cekData(['email' => $this->session->userdata('email')])
            ->row_array();

        $this->load->model('ModelProduk');
        $data['produk'] = $this->ModelProduk->getProduk();

        /* ================= VALIDASI FORM ================= */
        $this->form_validation->set_rules('nama_produk', 'Nama Produk', 'required|min_length[3]|max_length[100]');
        $this->form_validation->set_rules('harga', 'Harga Produk', 'required|numeric|greater_than[0]');
        $this->form_validation->set_rules('deskripsi', 'Deskripsi Produk', 'required|min_length[10]|max_length[500]');

        if ($this->form_validation->run() == false) {
            $this->load->view('templates/header', $data);
            $this->load->view('templates/sidebar', $data);
            $this->load->view('templates/topbar', $data);
            $this->load->view('produk/index', $data);
            $this->load->view('templates/footer');
            return;
        }

        /* ================= VALIDASI FILE WAJIB ================= */
        if (empty($_FILES['image']['name'])) {
            $this->session->set_flashdata(
                'pesan',
                '<div class="alert alert-danger">Gambar produk wajib diunggah.</div>'
            );
            redirect('produk');
            return;
        }

        if (empty($_FILES['pdf_file']['name'])) {
            $this->session->set_flashdata(
                'pesan',
                '<div class="alert alert-danger">File PDF produk wajib diunggah.</div>'
            );
            redirect('produk');
            return;
        }

        /* ================= PASTIKAN FOLDER ADA ================= */
        $imgPath = './assets/img/upload/';
        $pdfPath = './assets/pdf/';

        if (!is_dir($imgPath))
            mkdir($imgPath, 0777, true);
        if (!is_dir($pdfPath))
            mkdir($pdfPath, 0777, true);

        $this->load->library('upload');

        /* ================= UPLOAD GAMBAR ================= */
        $configImage = [
            'upload_path' => $imgPath,
            'allowed_types' => 'jpg|jpeg|png|webp',
            'encrypt_name' => true,
            'max_size' => 10240
        ];
        $this->upload->initialize($configImage);

        if (!$this->upload->do_upload('image')) {
            $this->session->set_flashdata(
                'pesan',
                '<div class="alert alert-danger">Upload gambar gagal: '
                . $this->upload->display_errors('', '') . '</div>'
            );
            redirect('produk');
            return;
        }
        $image_file = $this->upload->data('file_name');

        /* ================= UPLOAD PDF ================= */
        $configPdf = [
            'upload_path' => $pdfPath,
            'allowed_types' => 'pdf',
            'encrypt_name' => true,
            'max_size' => 20480
        ];
        $this->upload->initialize($configPdf);

        if (!$this->upload->do_upload('pdf_file')) {
            // hapus gambar jika pdf gagal
            unlink($imgPath . $image_file);

            $this->session->set_flashdata(
                'pesan',
                '<div class="alert alert-danger">Upload PDF gagal: '
                . $this->upload->display_errors('', '') . '</div>'
            );
            redirect('produk');
            return;
        }
        $pdf_file = $this->upload->data('file_name');

        /* ================= SIMPAN KE DB ================= */
        $insertData = [
            'nama_produk' => $this->input->post('nama_produk', true),
            'harga' => $this->input->post('harga', true),
            'deskripsi' => $this->input->post('deskripsi', true),
            'image' => $image_file,
            'pdf_file' => $pdf_file
        ];

        if ($this->ModelProduk->simpanProduk($insertData)) {
            $this->session->set_flashdata(
                'pesan',
                '<div class="alert alert-success">Produk berhasil ditambahkan.</div>'
            );
        } else {
            unlink($imgPath . $image_file);
            unlink($pdfPath . $pdf_file);

            $this->session->set_flashdata(
                'pesan',
                '<div class="alert alert-danger">Gagal menyimpan produk.</div>'
            );
        }

        redirect('produk');
    }


    public function hapusProduk()
    {
        $where = ['id' => $this->uri->segment(3)];
        $this->ModelProduk->hapusProduk($where);
        redirect('produk');
    }




    public function halaman()
    {
        // Ambil data user berdasarkan session email
        $data['judul'] = 'Profil Saya';
        if (class_exists('ModelProduk')) {
            $data['produk'] = $this->ModelProduk->getProduk();
        } else {
            log_message('error', 'ModelProduk tidak ditemukan.');
        }
        $data['produk'] = $this->ModelProduk->getProduk();
        // Cek apakah pengguna sudah login berdasarkan session email
        if ($this->session->userdata('email')) {
            // Ambil data user dari database
            $user = $this->ModelUser->cekData(['email' => $this->session->userdata('email')])->row_array();

            // Masukkan data user ke dalam array $data
            $data['image'] = $user['image'];
            $data['user'] = $user['nama'];
            $data['email'] = $user['email'];
            $data['tanggal_input'] = $user['tanggal_input'];
            $data['user_image'] = $user['image']; // Ambil gambar pengguna

        } else {
            // Jika tidak ada session email, anggap sebagai Pengunjung
            $data['user'] = 'Pengunjung';
            $data['user_image'] = 'assets/img/profile/default.jpg'; // Gambar default
        }

        // Load views dengan data yang sudah dipersiapkan
        $this->load->view('templates/not-home/header', $data);
        $this->load->view('produk/halaman', $data);
        $this->load->view('templates/templates-user/modal');
    }
    public function detailProduk()
    {
        $id = $this->uri->segment(3);
        $produk = $this->ModelProduk->joinKategoriProduk(['produk.id' => $id])->result();

        $data['user'] = "Pengunjung";
        $data['title'] = "Detail Produk";

        foreach ($produk as $fields) {
            $data['nama_produk'] = $fields->nama_produk;
            $data['deskripsi'] = $fields->deskripsi;
            $data['harga'] = $fields->harga;
            $data['image'] = $fields->image;
            $data['id'] = $id;
        }


        if ($this->session->userdata('email')) {
            $user = $this->ModelUser->cekData(['email' => $this->session->userdata('email')])->row_array();

            $data['user'] = $user['nama'];
            $data['user_image'] = $user['image']; // Ambil gambar pengguna

            $this->load->view('templates/not-home/header', $data);
            $this->load->view('produk/detail-produk', $data);
            $this->load->view('templates/templates-user/modal');
        } else {
            $data['user'] = 'Pengunjung';
            $data['user_image'] = 'assets/img/profile/default.jpg'; // Anda bisa memberikan path gambar default jika belum login
            $this->load->view('templates/not-home/header', $data);
            $this->load->view('produk/detail-produk', $data);
            $this->load->view('templates/templates-user/modal');
        }

    }
    public function checkout()
    {
        $this->load->model('ModelUser');

        // Cek apakah pengguna sudah login
        if ($this->session->userdata('email')) {
            // Ambil data JSON dari body request
            $data = json_decode($this->input->raw_input_stream, true);
            log_message('debug', 'POST Data: ' . print_r($data, true)); // Perbaikan: print_r menggunakan $data, bukan $_POST

            // Pastikan data ada dan valid
            if (!isset($data['id_produk']) || !isset($data['nama_produk']) || !isset($data['harga']) || !isset($data['quantity'])) {
                $this->output
                    ->set_content_type('application/json')
                    ->set_output(json_encode(['error' => 'Data tidak lengkap.']));
                return;
            }

            // Ambil data dari request
            $id_produk = $data['id_produk'];
            $nama_produk = $data['nama_produk'];
            $harga = $data['harga'];
            $quantity = $data['quantity'];
            $first_name = isset($data['first_name']) ? $data['first_name'] : 'Anonymous';
            $email = isset($data['email']) ? $data['email'] : 'no-email@provided.com';

            // Data transaksi untuk Midtrans
            $transaction_data = [
                'transaction_details' => [
                    'order_id' => uniqid('order-'), // ID unik untuk transaksi
                    'gross_amount' => $harga * $quantity,
                ],
                'item_details' => [
                    [
                        'id' => $id_produk,
                        'price' => $harga,
                        'quantity' => $quantity,
                        'name' => $nama_produk,
                    ]
                ],
                'customer_details' => [
                    'first_name' => $first_name,
                    'email' => $email,
                ]
            ];

            try {
                // Generate Snap Token
                $snapToken = \Midtrans\Snap::getSnapToken($transaction_data);
                $this->output
                    ->set_content_type('application/json')
                    ->set_output(json_encode(['token' => $snapToken]));
            } catch (Exception $e) {
                // Tangani error jika Midtrans gagal
                $this->output
                    ->set_content_type('application/json')
                    ->set_output(json_encode(['error' => $e->getMessage()]));
            }
        } else {
            // Pengguna belum login
            $this->session->set_flashdata('pesan', 'Silakan login untuk mengunduh PDF ini.');
            redirect('home');
        }
    }




    public function download($id)
    {
        if (!$this->session->userdata('can_download_' . $id)) {
            show_error('Akses ditolak. Silakan beli produk terlebih dahulu.');
        }

        $produk = $this->ModelProduk->getById($id);

        $file = FCPATH . 'assets/pdf/' . $produk->pdf_file;

        if (!file_exists($file)) {
            show_error('File tidak ditemukan');
        }

        // force download
        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="' . $produk->pdf_file . '"');
        readfile($file);
        exit;
    }

    public function paymentSuccess()
    {
        $data = json_decode(file_get_contents("php://input"), true);

        if (
            $data['transaction_status'] == 'settlement' ||
            $data['transaction_status'] == 'capture'
        ) {

            // simpan izin download ke session
            $this->session->set_userdata('can_download_' . $data['id_produk'], true);

            echo json_encode(['status' => 'ok']);
        } else {
            echo json_encode(['status' => 'failed']);
        }
    }


}