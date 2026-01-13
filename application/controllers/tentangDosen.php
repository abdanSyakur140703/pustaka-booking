<?php

class TentangDosen extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
    }

    public function index()
    {
        // Data statis tentang dosen
        $data['judul'] = 'Tentang Dosen';
        $data['nama_dosen'] = 'Prof. Dr. John Doe';
        $data['bidang_keahlian'] = 'Ilmu Komputer';
        $data['email'] = 'johndoe@universitas.ac.id';
        $data['deskripsi'] = 'Prof. Dr. John Doe adalah seorang pakar dalam bidang Ilmu Komputer dengan pengalaman lebih dari 20 tahun dalam penelitian dan pengajaran.';

       
        //jika sudah login dan jika belum login
        if ($this->session->userdata('email')) {
            $user = $this->ModelUser->cekData(['email' => $this->session->userdata('email')])->row_array();

            $data['user'] = $user['nama'];

            
            $this->load->view('tentang_dosen', $data);
            $this->load->view('templates/templates-user/modal');            
            $this->load->view('templates/templates-user/footer', $data);
        } else {
            $data['user'] = 'Pengunjung';
            
            $this->load->view('tentang_dosen', $data);
            $this->load->view('templates/templates-user/modal');
            $this->load->view('templates/templates-user/footer', $data);
        }
    }
}
