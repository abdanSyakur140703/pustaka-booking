<?php
class kontak extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
    }
    public function index()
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
                $this->load->view('kontak/index', $data);
                $this->load->view('templates/templates-user/modal');            
            } else {
                $data['user'] = 'Pengunjung';
                $data['user_image'] = 'assets/img/profile/default.jpg'; // Anda bisa memberikan path gambar default jika belum login
                $this->load->view('templates/not-home/header', $data);
            $this->load->view('kontak/index', $data);
            $this->load->view('templates/templates-user/modal');
            }
            
            
        }
        public function ubahProfil()
{
    $data['judul'] = 'Profil Saya';
    $user = $this->ModelUser->cekData(['email' => $this->session->userdata('email')])->row_array();
    
    // Tidak perlu loop, cukup langsung assign ke $data
    $data['image'] = $user['image'];
    $data['user'] = $user['nama'];
    $data['email'] = $user['email'];
    $data['tanggal_input'] = $user['tanggal_input'];
    
    $this->form_validation->set_rules('nama', 'Nama Lengkap', 'required|trim', [
        'required' => 'Nama tidak Boleh Kosong'
    ]);

    if ($this->form_validation->run() == false) {
        $data['user'] = $user['nama'];
                $data['user_image'] = $user['image']; // Ambil gambar pengguna
        $this->load->view('templates/not-home/header', $data);
        $this->load->view('member/ubah-anggota', $data);
        $this->load->view('templates/templates-user/modal');
        
    } else {
        $nama = $this->input->post('nama', true);
        $email = $this->input->post('email', true);
        
        // Jika ada gambar yang diupload
        $upload_image = $_FILES['image']['name'];
        if ($upload_image) {
            $config['upload_path'] = './assets/img/profile/';
            $config['allowed_types'] = 'gif|jpg|png|jpeg';
            $config['file_name'] = 'pro' . time();
            
            $this->load->library('upload', $config);
            
            if ($this->upload->do_upload('image')) {
                $gambar_lama = $user['image'];
                if ($gambar_lama != 'default.jpg') {
                    unlink(FCPATH . 'assets/img/profile/' . $gambar_lama);
                }
                
                $gambar_baru = $this->upload->data('file_name');
                $this->db->set('image', $gambar_baru);
            } else {
                $this->session->set_flashdata('pesan', '<div class="alert alert-danger alert-message" role="alert">Gagal mengupload gambar: ' . $this->upload->display_errors() . '</div>');
                redirect('member/ubahprofil');
            }
        }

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