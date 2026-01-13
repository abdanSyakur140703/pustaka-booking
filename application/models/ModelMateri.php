<?php
defined('BASEPATH') or exit('No direct script access allowed');

class ModelMateri extends CI_Model
{
    //manajemen buku
    public function getMateri()
    {
        return $this->db->get('materi_kuliah');
    }

    public function getLimitMateri()
    {
        $this->db->limit(5);
        return $this->db->get('materi_kuliah');
    }

    public function materiWhere($where)
    {
        return $this->db->get_where('materi_kuliah', $where);
    }

    public function getMateriById($id) {
        return $this->db->get_where('materi_kuliah', ['id' => $id])->row_array();
    }

    public function simpanMateri($data = null)
    {
        $this->db->insert('materi_kuliah',$data);
    }

    public function updateMateri($where = null, $data = null)
    {
        $this->db->update('materi_kuliah', $data, $where);
    }
    
    public function hapusMateri($where = null)
    {
        $this->db->delete('materi_kuliah', $where);
    }

    public function getTotalMateri() {
        return $this->db->count_all('materi_kuliah'); // Menghitung total baris pada tabel 'buku'
    }

        public function getAllMateri() {
            // Ambil semua data dari tabel materi_kuliah
            return $this->db->get('materi_kuliah')->result_array();
        }
    
    
}