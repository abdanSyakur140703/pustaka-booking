<?php if (!defined('BASEPATH'))
    exit('No Direct Script Access Allowed');
class Membership extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model('ModelMembership'); // Pastikan model diload di sini
        $this->load->model('ModelUser');  // Jika diperlukan untuk user
        $this->load->library('session'); // Pastikan session diload
    }

    public function gantiHarga()
    {
        $data['judul'] = 'Ganti Harga';
        $data['user'] = $this->ModelUser->cekData(['email' => $this->session->userdata('email')])->row_array();
        $data['membership'] = $this->ModelMembership->getMembership();

        $this->form_validation->set_rules('harga', 'Harga Membership', 'required|numeric|greater_than[0]', [
            'required' => 'Harga membership harus diisi',
            'numeric' => 'Harga membership harus berupa angka',
            'greater_than' => 'Harga membership harus lebih besar dari 0'
        ]);

        if ($this->form_validation->run() == false) {
            $this->load->view('templates/header', $data);
            $this->load->view('templates/sidebar', $data);
            $this->load->view('templates/topbar', $data);
            $this->load->view('membership/admin', $data);
            $this->load->view('templates/footer');
        } else {
            // Ambil harga baru dari input
            $newPrice = $this->input->post('harga');

            // Perbarui harga di database
            if ($this->ModelMembership->updateMembershipPrice($newPrice)) {
                $this->session->set_flashdata('message', '<div class="alert alert-success">Harga membership berhasil diperbarui</div>');
            } else {
                $this->session->set_flashdata('message', '<div class="alert alert-danger">Gagal memperbarui harga membership</div>');
            }

            redirect('membership/gantiHarga');
        }
    }



}