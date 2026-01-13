<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Api extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();

        // Tambahkan header CORS di sini
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
        header("Access-Control-Allow-Headers: Content-Type, Authorization");
        if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
            header('HTTP/1.1 200 OK');
            exit();
        }
        // Load model di constructor
        $this->load->model('ModelBuku');
        $this->load->model('ModelUser');
        $this->load->model('ModelEvent');
        $this->load->model('ModelMateri');
        $this->load->model('ModelBerita');
        $this->load->model('ModelProduk');
        $this->load->helper('security');  // Untuk sanitasi input data
        $this->load->library('form_validation');
        $this->load->library('upload');
        $this->load->helper('download');
        $this->load->model('ModelMembership'); // Memuat model
        require_once APPPATH . 'libraries/midtrans-php-master/Midtrans.php';

        // Set konfigurasi Midtrans
        \Midtrans\Config::$serverKey = 'SB-Mid-server-29FYM0W3zij1JADsdW2hTgVD';
        \Midtrans\Config::$isProduction = false; // Set ke true untuk lingkungan produksi
        \Midtrans\Config::$isSanitized = true;
        \Midtrans\Config::$is3ds = true;
    }

    public function register()
    {
        header('Content-Type: application/json');

        // Ambil data dari request
        $data = json_decode(file_get_contents("php://input"), true);
        log_message('debug', 'Data yang diterima dari request: ' . print_r($data, true));

        // Jika data null, kirim response error
        if (!$data) {
            http_response_code(400); // Bad request
            echo json_encode([
                'status' => 'error',
                'message' => 'Data tidak valid'
            ]);
            exit;
        }

        // Validasi data
        $this->load->library('form_validation');
        $this->form_validation->set_data($data);

        $this->form_validation->set_rules('nama', 'Nama Lengkap', 'required', [
            'required' => 'Nama Belum diisi!!'
        ]);
        $this->form_validation->set_rules('alamat', 'Alamat Lengkap', 'required', [
            'required' => 'Alamat Belum diisi!!'
        ]);
        $this->form_validation->set_rules('email', 'Alamat Email', 'required|trim|valid_email|is_unique[user.email]', [
            'valid_email' => 'Email Tidak Benar!!',
            'required' => 'Email Belum diisi!!',
            'is_unique' => 'Email Sudah Terdaftar!'
        ]);
        $this->form_validation->set_rules('no_tlp', 'Nomor Telepon', 'required|numeric', [
            'required' => 'Nomor Telepon Belum diisi!!',
            'numeric' => 'Nomor Telepon harus berupa angka!!'
        ]);
        $this->form_validation->set_rules('password', 'Password', 'required|min_length[3]', [
            'required' => 'Password Belum diisi!!',
            'min_length' => 'Password Terlalu Pendek'
        ]);

        if ($this->form_validation->run() == false) {
            // Jika validasi gagal, kirim pesan error
            http_response_code(400); // Bad request
            echo json_encode([
                'status' => 'error',
                'message' => strip_tags(validation_errors()) // Menghapus tag HTML untuk tampilan yang lebih rapi
            ]);
            exit;
        }

        // Data untuk disimpan ke database
        $user_data = [
            'nama' => htmlspecialchars($data['nama']),
            'alamat' => htmlspecialchars($data['alamat']),
            'email' => htmlspecialchars($data['email']),
            'no_tlp' => htmlspecialchars($data['no_tlp']),
            'image' => 'default.jpg', // Menyesuaikan dengan kode di web
            'password' => password_hash($data['password'], PASSWORD_BCRYPT),
            'role_id' => 2,
            'is_active' => 1,
            'tanggal_input' => time()
        ];

        // Simpan data ke database menggunakan simpanData
        // Simpan data ke database menggunakan simpanData
        $inserted_id = $this->ModelUser->simpanData($user_data);
        log_message('debug', 'ID yang dikembalikan setelah penyimpanan: ' . $inserted_id);

        if ($inserted_id !== false) {
            http_response_code(200); // OK
            echo json_encode([
                'status' => 'success',
                'message' => 'Registrasi berhasil',
                'user_id' => $inserted_id // Anda bisa mengembalikan ID pengguna yang baru dibuat jika perlu
            ]);
            exit;
        } else {
            http_response_code(500); // Internal Server Error
            echo json_encode([
                'status' => 'error',
                'message' => 'Gagal menyimpan data ke database'
            ]);
            exit;
        }

    }

    public function login()
    {
        // Mengambil input dari JSON body
        $input = json_decode(trim(file_get_contents('php://input')), true);

        // Validasi apakah email dan password diisi
        if (!isset($input['email']) || !isset($input['password'])) {
            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode(['status' => 'error', 'message' => 'Email dan password wajib diisi!']));
            return;
        }

        $email = $this->security->xss_clean($input['email']);
        $password = $input['password'];

        // Mengecek user berdasarkan email
        $user = $this->ModelUser->cekData(['email' => $email])->row_array();

        if ($user) {
            // Periksa apakah user aktif
            if ($user['is_active'] == 1) {
                // Verifikasi password
                if (password_verify($password, $user['password'])) {

                    // Mengambil status membership langsung dari database
                    $membership_status = $user['membership']; // Mengambil status membership dari kolom 'membership' di tabel user

                    // Data yang dikirimkan setelah login berhasil
                    $data = [
                        'id_user' => $user['id'],
                        'email' => $user['email'],
                        'role_id' => $user['role_id'],
                        'user_image' => $user['image'],
                        'nama' => $user['nama'],
                        'no_tlp' => $user['no_tlp'],
                        'membership_status' => $membership_status // Menambahkan status membership
                    ];

                    // Mengembalikan respons sukses dengan data user dan status membership
                    $this->output
                        ->set_content_type('application/json')
                        ->set_output(json_encode(['status' => 'success', 'message' => 'Login berhasil', 'data' => $data]));
                } else {
                    // Password salah
                    $this->output
                        ->set_content_type('application/json')
                        ->set_output(json_encode(['status' => 'error', 'message' => 'Password salah!']));
                }
            } else {
                // User belum aktif
                $this->output
                    ->set_content_type('application/json')
                    ->set_output(json_encode(['status' => 'error', 'message' => 'User belum diaktifasi!']));
            }
        } else {
            // Email tidak ditemukan
            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode(['status' => 'error', 'message' => 'Email tidak terdaftar!']));
        }
    }

    public function myProfil()
    {
        if ($this->session->userdata('email')) {
            $user = $this->ModelUser->cekData(['email' => $this->session->userdata('email')]);
            if ($user) {
                $user['image'] = file_exists(FCPATH . 'assets/img/profile/' . $user['image'])
                    ? base_url('assets/img/profile/' . $user['image'])
                    : base_url('assets/img/profile/default.jpg');
                echo json_encode(['status' => 'success', 'data' => $user]);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'User tidak ditemukan']);
            }
        } else {
            echo json_encode(['status' => 'error', 'message' => 'User belum login']);
        }
    }

    public function updateProfile()
    {
        // Ambil data dari $_POST (bukan JSON)
        $nama = $this->input->post('nama');
        $email = $this->input->post('email');

        // Pastikan data yang diperlukan ada
        if (!$nama || !$email) {
            echo json_encode(['status' => 'error', 'message' => 'Nama dan email diperlukan']);
            return;
        }

        // Validasi input
        $this->form_validation->set_data(['nama' => $nama, 'email' => $email]);
        $this->form_validation->set_rules('nama', 'Nama Lengkap', 'required|trim');
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email|trim');

        if ($this->form_validation->run() == false) {
            echo json_encode(['status' => 'error', 'message' => validation_errors()]);
            return;
        }

        // Cek apakah ada gambar yang diunggah
        if (isset($_FILES['image']['name']) && $_FILES['image']['name'] != '') {
            $upload_path = realpath(APPPATH . '../assets/img/profile/');
            if (!is_dir($upload_path) || !is_writable($upload_path)) {
                echo json_encode(['status' => 'error', 'message' => 'Direktori upload tidak valid atau tidak dapat diakses.']);
                return;
            }

            // Konfigurasi upload gambar
            $config['upload_path'] = $upload_path;
            $config['allowed_types'] = 'gif|jpg|png|jpeg';
            $config['file_name'] = 'pro' . time();
            $config['max_size'] = 4048; // Maksimal 4MB

            $this->upload->initialize($config);

            if ($this->upload->do_upload('image')) {
                // Ambil gambar lama dari database
                $this->db->select('image');
                $this->db->where('email', $email); // Atau gunakan 'id' jika perlu
                $query = $this->db->get('user');
                $data_input = $query->row_array();

                $gambar_lama = $data_input['image'];
                if ($gambar_lama != 'default.jpg' && file_exists($upload_path . '/' . $gambar_lama)) {
                    unlink($upload_path . '/' . $gambar_lama); // Hapus gambar lama
                }

                // Ambil nama file gambar baru
                $gambar_baru = $this->upload->data('file_name');

                // Update gambar di database
                $this->db->set('image', $gambar_baru);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Gagal mengupload gambar: ' . $this->upload->display_errors()]);
                return;
            }
        }

        // Update data pengguna di database
        $this->db->set('nama', $nama);
        $this->db->where('email', $email); // Atau gunakan 'id' jika perlu
        if ($this->db->update('user')) {
            echo json_encode([
                'status' => 'success',
                'message' => 'Profil berhasil diperbarui',
                'image' => isset($gambar_baru) ? $gambar_baru : null
            ]);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Gagal memperbarui profil']);
        }
    }


    public function logout()
    {
        // Hapus session pengguna
        $this->session->unset_userdata('email');
        $this->session->unset_userdata('role_id');

        // Set response JSON secara langsung
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode([
                'status' => 'success',
                'message' => 'Anda telah logout!'
            ]));
    }
    public function home()
    {
        // Siapkan array untuk data yang akan dikirim
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
        header("Access-Control-Allow-Headers: Content-Type, Authorization");
        $data = [
            'judul' => "Katalog Buku",
            'buku' => [],
            'produk' => [],
            'user' => 'Pengunjung',
            'user_image' => 'assets/img/profile/default.jpg',
            'email' => null,
            'no_tlp' => null,
        ];

        // Ambil data buku
        $buku = $this->ModelBuku->getBuku();
        if ($buku->num_rows() > 0) {
            $data['buku'] = $buku->result();
        } else {
            log_message('error', 'Tidak ada data buku ditemukan.');
        }

        // Ambil data produk
        $produk = $this->ModelProduk->getProduk();
        if (!empty($produk)) {
            $data['produk'] = $produk;
        } else {
            log_message('error', 'Tidak ada data produk ditemukan.');
        }

        // Periksa apakah user sedang login
        if ($this->session->userdata('email')) {
            $user = $this->ModelUser->cekData(['email' => $this->session->userdata('email')])->row_array();
            if (!empty($user)) {
                $data['user'] = $user['nama'];
                $data['user_image'] = $user['image'];
                $data['email'] = $user['email'];
                $data['no_tlp'] = $user['no_tlp'];
            } else {
                log_message('error', 'Data user tidak ditemukan di database.');
            }
        }

        // Selalu kembalikan data dalam format JSON
        header('Content-Type: application/json');
        echo json_encode($data);
    }
    public function downloadPdf($id)
    {
        // Ambil data buku berdasarkan ID
        $buku = $this->ModelBuku->getBukuById($id);

        // Cek apakah buku ditemukan dan memiliki file PDF
        if ($buku && !empty($buku['pdf_file'])) {

            // Cek apakah buku eksklusif
            if ($buku['is_exclusive'] == 1) {
                // Ambil token autentikasi dari header
                $authToken = $this->input->get_request_header('Authorization', TRUE);

                if ($authToken) {
                    // Verifikasi token dan dapatkan data pengguna
                    $user = $this->ModelUser->cekData(['api_token' => $authToken])->row_array();

                    if ($user) {
                        // Cek apakah pengguna adalah admin atau memiliki membership
                        if ($user['role_id'] == 1 || $user['membership'] == 1) {
                            // Jika admin atau memiliki membership, izinkan unduhan
                            $filePath = './assets/pdf/' . $buku['pdf_file'];
                            if (file_exists($filePath)) {
                                $this->output
                                    ->set_content_type('application/pdf')
                                    ->set_header('Content-Disposition: attachment; filename="' . $buku['pdf_file'] . '"')
                                    ->set_output(file_get_contents($filePath));
                            } else {
                                $this->output
                                    ->set_status_header(404)
                                    ->set_output(json_encode(['message' => 'File PDF tidak ditemukan.']));
                            }
                        } else {
                            // Jika bukan admin dan tidak memiliki membership
                            $this->output
                                ->set_status_header(403)
                                ->set_output(json_encode(['message' => 'Anda tidak memiliki akses untuk mendownload PDF ini. Silakan upgrade membership Anda.']));
                        }
                    } else {
                        $this->output
                            ->set_status_header(401)
                            ->set_output(json_encode(['message' => 'Token tidak valid. Silakan login kembali.']));
                    }
                } else {
                    $this->output
                        ->set_status_header(401)
                        ->set_output(json_encode(['message' => 'Token otentikasi tidak ditemukan. Silakan login terlebih dahulu.']));
                }
            } else {
                // Jika buku tidak eksklusif, izinkan unduhan untuk semua orang
                $filePath = './assets/pdf/' . $buku['pdf_file'];
                if (file_exists($filePath)) {
                    $this->output
                        ->set_content_type('application/pdf')
                        ->set_header('Content-Disposition: attachment; filename="' . $buku['pdf_file'] . '"')
                        ->set_output(file_get_contents($filePath));
                } else {
                    $this->output
                        ->set_status_header(404)
                        ->set_output(json_encode(['message' => 'File PDF tidak ditemukan.']));
                }
            }
        } else {
            $this->output
                ->set_status_header(404)
                ->set_output(json_encode(['message' => 'Buku tidak ditemukan.']));
        }
    }
    public function publikasi()
    {
        // Ambil data buku
        $buku = $this->ModelBuku->getBuku()->result();

        // Ambil data pengguna berdasarkan email di session
        $user = null;
        if ($this->session->userdata('email')) {
            $user = $this->ModelUser->cekData(['email' => $this->session->userdata('email')])->row_array();
            $user_data = [
                'nama' => $user['nama'],
                'image' => $user['image'],
                'email' => $user['email'],
                'tanggal_input' => $user['tanggal_input'],
            ];
        } else {
            // Data default untuk pengguna yang belum login
            $user_data = [
                'nama' => 'Pengunjung',
                'image' => 'assets/img/profile/default.jpg',
                'email' => '',
                'tanggal_input' => '',
            ];
        }

        // Format data untuk JSON
        $response = [
            'status' => true,
            'judul' => 'Publikasi',
            'buku' => $buku,
            'user' => $user_data,
        ];

        // Kembalikan response sebagai JSON
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($response));
    }
    public function detailBuku()
    {
        $id = $this->uri->segment(3); // Mengambil id dari URL parameter
        $buku = $this->ModelBuku->joinKategoriBuku(['buku.id' => $id])->result(); // Query database untuk mengambil data buku

        // Inisialisasi array untuk data response
        $data = [];

        foreach ($buku as $fields) {
            // Ambil data buku
            $data['judul'] = $fields->judul_buku;
            $data['pengarang'] = $fields->pengarang;
            $data['penerbit'] = $fields->penerbit;
            $data['tahun'] = $fields->tahun_terbit;
            $data['isbn'] = $fields->isbn;
            $data['gambar'] = 'http://10.0.2.2/pustaka-booking/assets/img/upload/' . $fields->image;
            $data['deskripsi'] = $fields->deskripsi;
            $data['id'] = $id;
        }


        // Kirimkan data sebagai JSON
        echo json_encode($data);
    }
    public function events()
    {
        // Ambil data event
        $events = $this->ModelEvent->getEvent()->result();

        // Format data event untuk JSON
        $eventData = [];
        foreach ($events as $event) {
            $eventData[] = [
                'id_event' => $event->id_event,
                'judul_event' => htmlspecialchars($event->judul_event),
                'tanggal_event' => $event->tanggal_event,
                'lokasi' => htmlspecialchars($event->lokasi),
                'gambar' => htmlspecialchars($event->gambar),
            ];
        }

        // Ambil data pengguna berdasarkan email di session
        if ($this->session->userdata('email')) {
            $user = $this->ModelUser->cekData(['email' => $this->session->userdata('email')])->row_array();

            // Siapkan data pengguna
            $userData = [
                'nama' => htmlspecialchars($user['nama']),
                'image' => base_url('assets/img/profile/' . htmlspecialchars($user['image'])),
                'email' => htmlspecialchars($user['email']),
                'tanggal_input' => $user['tanggal_input'],
            ];
        } else {
            // Data default untuk pengguna yang belum login
            $userData = [
                'nama' => 'Pengunjung',
                'image' => base_url('assets/img/profile/default.jpg'),
                'email' => '',
                'tanggal_input' => '',
            ];
        }

        // Format response API
        $response = [
            'status' => true,
            'message' => 'Data berhasil diambil',
            'data' => [
                'events' => $eventData,
                'user' => $userData,
            ],
        ];

        // Kembalikan response sebagai JSON
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($response));
    }

    public function detailEvent()
    {
        header('Content-Type: application/json'); // Tetapkan header respons JSON
        try {
            $id = $this->uri->segment(3); // Ambil ID dari URL
            $event = $this->ModelEvent->joinKategoriEvent(['events.id_event' => $id])->result();

            if (empty($event)) {
                echo json_encode(['error' => 'Event tidak ditemukan.']);
                return;
            }

            $data = [];

            foreach ($event as $fields) {
                $data = [
                    'judul_event' => $fields->judul_event,
                    'deskripsi' => $fields->deskripsi,
                    'tanggal_event' => $fields->tanggal_event,
                    'waktu_event' => $fields->waktu_event,
                    'lokasi' => $fields->lokasi,
                    'gambar' => 'http://10.0.2.2/pustaka-booking/assets/img/events/' . $fields->gambar,
                    'id_event' => $id,
                ];
            }

            echo json_encode($data); // Kirimkan data sebagai JSON
        } catch (Exception $e) {
            echo json_encode(['error' => 'Terjadi kesalahan di server: ' . $e->getMessage()]);
        }
    }
    public function materi()
    {
        $response = [];

        // Ambil semua data materi
        $materi_kuliah = $this->ModelMateri->getAllMateri();

        if ($materi_kuliah) {
            $response['status'] = 'success';
            $response['materi_kuliah'] = $materi_kuliah;
        } else {
            $response['status'] = 'error';
            $response['message'] = 'Tidak ada materi yang ditemukan.';
        }

        // Kembalikan dalam format JSON
        echo json_encode($response);
    }
    public function berita()
    {
        // Ambil data event
        $berita = $this->ModelBerita->getBerita()->result();

        // Format data event untuk JSON
        $beritaData = [];
        foreach ($berita as $berita) {
            $beritaData[] = [
                'id_berita' => $berita->id_berita,
                'judul_berita' => htmlspecialchars($berita->judul_berita),
                'tanggal_terbit' => $berita->tanggal_terbit,
                'konten' => htmlspecialchars($berita->konten),
                'penulis' => htmlspecialchars($berita->penulis),
                'gambar' => htmlspecialchars($berita->gambar),
            ];
        }

        // Ambil data pengguna berdasarkan email di session
        if ($this->session->userdata('email')) {
            $user = $this->ModelUser->cekData(['email' => $this->session->userdata('email')])->row_array();

            // Siapkan data pengguna
            $userData = [
                'nama' => htmlspecialchars($user['nama']),
                'image' => base_url('assets/img/profile/' . htmlspecialchars($user['image'])),
                'email' => htmlspecialchars($user['email']),
                'tanggal_input' => $user['tanggal_input'],
            ];
        } else {
            // Data default untuk pengguna yang belum login
            $userData = [
                'nama' => 'Pengunjung',
                'image' => base_url('assets/img/profile/default.jpg'),
                'email' => '',
                'tanggal_input' => '',
            ];
        }

        // Format response API
        $response = [
            'status' => true,
            'message' => 'Data berhasil diambil',
            'data' => [
                'berita' => $beritaData,
                'user' => $userData,
            ],
        ];

        // Kembalikan response sebagai JSON
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($response));
    }
    public function detailBerita()
    {
        // Tetapkan header respons JSON
        header('Content-Type: application/json');

        try {
            // Ambil ID dari URL
            $id = $this->uri->segment(3);

            // Periksa apakah ID valid
            if (!$id || !is_numeric($id)) {
                echo json_encode(['error' => 'ID berita tidak valid.']);
                return;
            }

            // Ambil data berita berdasarkan ID
            $berita = $this->ModelBerita->joinKategoriBerita(['news.id_berita' => $id])->result();

            // Periksa apakah berita ditemukan
            if (empty($berita)) {
                echo json_encode(['error' => 'Berita tidak ditemukan.']);
                return;
            }

            // Siapkan data respons
            $data = [];
            foreach ($berita as $fields) {
                $data = [
                    'judul_berita' => $fields->judul_berita,
                    'konten' => $fields->konten,
                    'tanggal_terbit' => $fields->tanggal_terbit,
                    'penulis' => $fields->penulis,
                    'gambar' => 'http://10.0.2.2/pustaka-booking/assets/img/berita/' . $fields->gambar,
                    'id_berita' => $id,
                ];
            }

            // Kirimkan data sebagai JSON
            echo json_encode($data);
        } catch (Exception $e) {
            // Tangani kesalahan server
            echo json_encode(['error' => 'Terjadi kesalahan di server: ' . $e->getMessage()]);
        }
    }
    public function create_transaction()
    {
        header('Content-Type: application/json');
        try {
            // Ambil email dari data JSON yang dikirim
            $data = json_decode(file_get_contents('php://input'), true);
            $email = isset($data['email']) ? $data['email'] : null;

            if (!$email) {
                throw new Exception('Email harus disertakan dalam permintaan.');
            }

            // Cek data pengguna berdasarkan email
            $user = $this->ModelUser->cekData(['email' => $email])->row_array();
            if (!$user) {
                throw new Exception('Pengguna tidak ditemukan.');
            }

            // Ambil harga membership
            $harga = $this->ModelMembership->get_membership_price();
            if (!$harga) {
                throw new Exception('Harga membership tidak ditemukan.');
            }

            // Mengisi parameter transaksi
            $params = array(
                'transaction_details' => array(
                    'order_id' => uniqid(), // Membuat ID unik untuk transaksi
                    'gross_amount' => $harga, // Total harga
                ),
                'customer_details' => array(
                    'first_name' => $user['nama'],
                    'email' => $user['email'],
                    'phone' => $user['no_tlp'],
                ),
            );

            // Mendapatkan Snap Token dari Midtrans
            $snapToken = \Midtrans\Snap::getSnapToken($params);

            // Kembalikan respons JSON dengan token
            echo json_encode(array('status' => 'success', 'snap_token' => $snapToken));
        } catch (Exception $e) {
            // Tangani kesalahan dengan respons JSON
            echo json_encode(array('status' => 'error', 'message' => $e->getMessage()));
        }
    }
    public function update_membership()
    {
        // Mendapatkan data dari request
        $input = json_decode(file_get_contents('php://input'), true);

        // Validasi input
        if (!isset($input['email'])) {
            $response = [
                'status' => 'error',
                'message' => 'Email tidak disertakan dalam permintaan.'
            ];
            echo json_encode($response);
            return;
        }

        $email = $input['email'];

        // Cek apakah email ada di database
        $user = $this->db->get_where('user', ['email' => $email])->row();
        if (!$user) {
            $response = [
                'status' => 'error',
                'message' => 'Pengguna dengan email tersebut tidak ditemukan.'
            ];
            echo json_encode($response);
            return;
        }

        // Update status membership
        $this->db->set('membership', 1);
        $this->db->where('email', $email);
        $update = $this->db->update('user');

        if ($update) {
            $response = [
                'status' => 'success',
                'message' => 'Membership berhasil diperbarui.'
            ];
        } else {
            $response = [
                'status' => 'error',
                'message' => 'Gagal memperbarui membership. Silakan coba lagi.'
            ];
        }

        echo json_encode($response);
    }
    public function produkHalaman()
    {
        // Ambil data buku
        $produk = $this->ModelProduk->getProduk(); // Hapus .result()

        // Ambil data pengguna berdasarkan email di session
        $user = null;
        if ($this->session->userdata('email')) {
            $user = $this->ModelUser->cekData(['email' => $this->session->userdata('email')])->row_array();
            $user_data = [
                'nama' => $user['nama'],
                'image' => $user['image'],
                'email' => $user['email'],
                'tanggal_input' => $user['tanggal_input'],
            ];
        } else {
            // Data default untuk pengguna yang belum login
            $user_data = [
                'nama' => 'Pengunjung',
                'image' => 'assets/img/profile/default.jpg',
                'email' => '',
                'tanggal_input' => '',
            ];
        }

        // Format data untuk JSON
        $response = [
            'status' => true,
            'judul' => 'Publikasi',
            'produk' => $produk,
            'user' => $user_data,
        ];

        // Kembalikan response sebagai JSON
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($response));
    }

    public function detailProduk()
    {
        // Ambil ID produk dari URI segment
        $id = $this->uri->segment(3);

        // Ambil data produk berdasarkan ID
        $produk = $this->ModelProduk->joinKategoriProduk(['produk.id' => $id])->result();

        // Cek apakah data produk ditemukan
        if (empty($produk)) {
            $this->output
                ->set_content_type('application/json')
                ->set_status_header(404)
                ->set_output(json_encode([
                    'status' => 'error',
                    'message' => 'Produk tidak ditemukan',
                ]));
            return;
        }

        // Format data produk
        $response = [];
        foreach ($produk as $fields) {
            $response = [
                'id' => $id,
                'nama_produk' => $fields->nama_produk,
                'deskripsi' => $fields->deskripsi,
                'harga' => $fields->harga,
                'image' => $fields->image, // Pastikan path gambar benar
            ];
        }



        // Kembalikan data dalam format JSON
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode([
                'status' => 'success',
                'data' => $response,
            ]));
    }

    public function checkout()
    {
        $log_file = APPPATH . 'logs/checkout.log';

        $data = json_decode($this->input->raw_input_stream, true);
        file_put_contents($log_file, "Request Data: " . json_encode($data) . PHP_EOL, FILE_APPEND);

        if (!isset($data['id_produk'], $data['nama_produk'], $data['harga'], $data['quantity'])) {
            $error_message = "Data tidak lengkap.";
            file_put_contents($log_file, "Error: $error_message" . PHP_EOL, FILE_APPEND);
            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode(['error' => $error_message]));
            return;
        }

        $transaction_data = [
            'transaction_details' => [
                'order_id' => uniqid('order-'),
                'gross_amount' => $data['harga'] * $data['quantity'],
            ],
            'item_details' => [
                [
                    'id' => $data['id_produk'],
                    'price' => $data['harga'],
                    'quantity' => $data['quantity'],
                    'name' => $data['nama_produk'],
                ]
            ],
            'customer_details' => [
                'first_name' => $data['first_name'],
                'email' => $data['email'],
            ]
        ];

        try {
            $snapToken = \Midtrans\Snap::getSnapToken($transaction_data);
            file_put_contents($log_file, "Snap Token: $snapToken" . PHP_EOL, FILE_APPEND);

            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode(['token' => $snapToken]));
        } catch (Exception $e) {
            $error_message = $e->getMessage();
            file_put_contents($log_file, "Midtrans Error: $error_message" . PHP_EOL, FILE_APPEND);

            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode(['error' => $error_message]));
        }
    }
    public function tes()
    {
        echo json_encode(['status' => 'ok']);
    }
    public function download($id)
    {
        // Load model produk
        $this->load->model('ModelProduk');

        // Ambil data produk berdasarkan ID
        $produk = $this->ModelProduk->getProdukById($id);

        // Log untuk memastikan data produk ditemukan
        log_message('info', 'Data Produk: ' . json_encode($produk));

        if (!$produk) {
            // Jika produk tidak ditemukan
            $this->output
                ->set_status_header(404)
                ->set_output(json_encode(['error' => 'Produk tidak ditemukan!']));
            return;
        }

        // Path lengkap file PDF
        $file_path = FCPATH . 'assets/pdf/' . $produk['pdf_file'];

        // Log untuk memastikan path file benar
        log_message('info', "File path: {$file_path}");

        // Cek apakah file ada
        if (!file_exists($file_path)) {
            log_message('error', "File tidak ditemukan: {$file_path}");
            $this->output
                ->set_status_header(404)
                ->set_output(json_encode(['error' => 'File tidak ditemukan!']));
            return;
        }

        // Kembalikan nama file atau path file untuk digunakan di aplikasi React Native
        $this->output
            ->set_status_header(200)
            ->set_output(json_encode(['file_name' => $produk['pdf_file']]));
    }

}


