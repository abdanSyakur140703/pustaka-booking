<?php
defined('BASEPATH') or exit('No direct script access allowed');

class ModelBerita extends CI_Model
{
    //manajemen buku
    public function getBerita()
    {
        return $this->db->get('news');
    }

    public function getLimitBerita()
    {
        $this->db->limit(5);
        return $this->db->get('news');
    }

    public function beritaWhere($where)
    {
        return $this->db->get_where('news', $where);
    }

    public function getBeritaById($id) {
        return $this->db->get_where('news', ['id_Berita' => $id])->row_array();
    }

    public function simpanBerita($data = null)
    {
        $this->db->insert('news',$data);
    }

    public function updateBerita($where = null, $data = null)
    {
        $this->db->update('news', $data, $where);
    }
    
    public function hapusBerita($where = null)
    {
        $this->db->delete('news', $where);
    }

    public function getTotalBerita() {
        return $this->db->count_all('news'); // Menghitung total baris pada tabel 'buku'
    }
    public function joinKategoriBerita($where)
    {
        $this->db->from('news');
        $this->db->where($where);
        return $this->db->get();
    }
}