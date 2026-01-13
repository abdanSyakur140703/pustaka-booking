<?php
class Member extends CI_Controller
{
    function __construct()
    {
        parent::__construct();

    }
    public function index()
    {
        $this->_login();
    }
    private function _login()
    {
        $email = htmlspecialchars($this->input->post('email', true));
        $password = $this->input->post('password', true);
        $user = $this->ModelUser->cekData(['email' => $email])->row_array();
        //jika usernya ada
        if ($user) {
            //jika user sudah aktif
            if ($user['is_active'] == 1) {
                //cek password
                if (password_verify($password, $user['password'])) {
                    $data = [
                        'email' => $user['email'],
                        'role_id' => $user['role_id'],
                        'id_user' => $user['id'],
                        'nama' => $user['nama']
                    ];

                    $this->session->set_userdata($data);
                    redirect('home');
                } else {
                    $this->session->set_flashdata('pesan', '<div class="alert alert-danger alert-message" role="alert">Password salah!!</div>');
                    redirect('home');
                }
            } else {
                $this->session->set_flashdata('pesan', '<div class="alert alert-danger alert-message" role="alert">User belum diaktifasi!!</div>');
                redirect('home');
            }
        } else {
            $this->session->set_flashdata('pesan', '<div class="alert alert-danger alert-message" role="alert">Email tidak terdaftar!!</div>');
            redirect('home');
        }
    }
    public function daftar()
    {
        $this->form_validation->set_rules('nama', 'Nama Lengkap', 'required');
        $this->form_validation->set_rules('alamat', 'Alamat Lengkap', 'required');
        $this->form_validation->set_rules(
            'email',
            'Alamat Email',
            'required|trim|valid_email|is_unique[user.email]',
            ['is_unique' => 'Email sudah terdaftar!']
        );
        $this->form_validation->set_rules('no_tlp', 'Nomor Telepon', 'required|numeric');
        $this->form_validation->set_rules(
            'password1',
            'Password',
            'required|trim|min_length[3]|matches[password2]'
        );
        $this->form_validation->set_rules(
            'password2',
            'Ulangi Password',
            'required|trim|matches[password1]'
        );

        if ($this->form_validation->run() == false) {

            $this->session->set_flashdata(
                'pesan',
                '<div class="alert alert-danger alert-message" role="alert">
                Pendaftaran gagal! Cek kembali data Anda.
            </div>'
            );
            redirect(base_url());

        } else {

            $data = [
                'nama' => htmlspecialchars($this->input->post('nama', true)),
                'alamat' => htmlspecialchars($this->input->post('alamat', true)),
                'email' => htmlspecialchars($this->input->post('email', true)),
                'no_tlp' => htmlspecialchars($this->input->post('no_tlp', true)),
                'image' => 'default.jpg',
                'password' => password_hash($this->input->post('password1'), PASSWORD_DEFAULT),
                'role_id' => 2,
                'membership' => 0,
                'is_active' => 1,
                'tanggal_input' => time()
            ];

            $this->ModelUser->simpanData($data);

            $this->session->set_flashdata(
                'pesan',
                '<div class="alert alert-success alert-message" role="alert">
                Akun berhasil dibuat, silakan login.
            </div>'
            );

            redirect(base_url());
        }
    }



    public function myProfil()
    {
        $data['judul'] = 'Profil Saya';
        $user = $this->ModelUser->cekData(['email' => $this->session->userdata('email')])->row_array();
        foreach ($user as $a) {
            $data = [
                'image' => $user['image'],
                'user' => $user['nama'],
                'email' => $user['email'],
                'tanggal_input' => $user['tanggal_input'],
            ];
        }
        if ($this->session->userdata('email')) {
            $user = $this->ModelUser->cekData(['email' => $this->session->userdata('email')])->row_array();

            $data['user'] = $user['nama'];
            $data['user_image'] = $user['image']; // Ambil gambar pengguna

            $this->load->view('templates/not-home/header', $data);
            $this->load->view('member/index', $data);
            $this->load->view('templates/templates-user/modal');
        } else {
            $data['user'] = 'Pengunjung';
            $data['user_image'] = 'assets/img/profile/default.jpg'; // Anda bisa memberikan path gambar default jika belum login
            $this->load->view('templates/not-home/header', $data);
            $this->load->view('member/index', $data);
            $this->load->view('templates/templates-user/modal');
        }


    }
    public function ubahProfil()
    {


        $data['judul'] = 'Profil Saya';

        $user = $this->ModelUser->cekData(['email' => $this->session->userdata('email')])->row_array();
        $data['image'] = $user['image'];
        $data['user_image'] = $user['image'];
        $data['user'] = $user['nama'];
        $data['email'] = $user['email'];
        $data['tanggal_input'] = $user['tanggal_input'];
        $data['no_tlp'] = $user['no_tlp'];

        // Menetapkan aturan validasi
        $this->form_validation->set_rules('nama', 'Nama Lengkap', 'required|trim', [
            'required' => 'Nama tidak boleh kosong'
        ]);
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email|trim', [
            'required' => 'Email tidak boleh kosong',
            'valid_email' => 'Format email tidak valid'
        ]);

        if ($this->form_validation->run() == false) {

            $this->load->view('templates/not-home/header', $data);
            $this->load->view('member/ubah-anggota', $data);
            $this->load->view('templates/templates-user/modal');
        } else {

            $nama = $this->input->post('nama', true);
            $email = $this->input->post('email', true);
            $upload_image = $_FILES['image']['name'];

            if ($upload_image) {

                $upload_path = realpath(APPPATH . '../assets/img/profile/');

                // Validasi apakah path tersedia dan dapat diakses
                if (!is_dir($upload_path) || !is_writable($upload_path)) {

                    $this->session->set_flashdata('pesan', '<div class="alert alert-danger alert-message" role="alert">Direktori upload tidak valid atau tidak dapat diakses.</div>');
                    redirect('member/ubahprofil');
                    return;
                } else {
                    log_message('info', 'Path upload valid dan dapat diakses: ' . $upload_path);
                }

                // Konfigurasi upload
                $config['upload_path'] = $upload_path;
                $config['allowed_types'] = 'gif|jpg|png|jpeg';
                $config['file_name'] = 'pro' . time(); // Nama file unik
                $config['max_size'] = 2048; // Maksimal 2MB

                // Memastikan library upload hanya diload sekali
                if (!isset($this->upload)) {
                    $this->load->library('upload', $config);
                } else {
                    $this->upload->initialize($config);
                }

                // Proses upload
                if ($this->upload->do_upload('image')) {

                    $gambar_lama = $user['image'];
                    if ($gambar_lama != 'default.jpg' && file_exists($upload_path . '/' . $gambar_lama)) {
                        unlink($upload_path . '/' . $gambar_lama);
                    }

                    $gambar_baru = $this->upload->data('file_name');

                    $this->db->set('image', $gambar_baru);
                } else {
                    $error_message = $this->upload->display_errors('', '');

                    $this->session->set_flashdata('pesan', '<div class="alert alert-danger alert-message" role="alert">Gagal mengupload gambar: ' . $error_message . '</div>');
                    redirect('member/ubahprofil');
                    return;
                }
            } else {
                log_message('info', 'Tidak ada gambar yang diunggah');
            }

            // Mengupdate data profil di database
            $this->db->set('nama', $nama);
            $this->db->where('email', $email);
            $this->db->update('user');


            $this->session->set_flashdata('pesan', '<div class="alert alert-success alert-message" role="alert">Profil Berhasil diubah</div>');
            redirect('member/myprofil');
        }
    }
    public function logout()
    {
        $this->session->unset_userdata('email');
        $this->session->unset_userdata('role_id');

        $this->session->set_flashdata('pesan', '<div class="alert alert-success alert-message" role="alert">Anda telah logout!!</div>');
        redirect('home');
    }
}