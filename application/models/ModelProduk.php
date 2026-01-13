<?php
defined('BASEPATH') or exit('No direct script access allowed');

class ModelProduk extends CI_Model
{
    // Fungsi untuk mengambil semua data produk (mengembalikan objek)
    public function getProduk()
    {
        return $this->db->get('produk')->result(); // Mengembalikan objek
    }

    // Fungsi untuk menyimpan data produk baru
    public function simpanProduk($data)
    {
        return $this->db->insert('produk', $data);
    }

    // Fungsi untuk mengambil produk berdasarkan ID (mengembalikan objek)
    public function getProdukById($id)
    {
        return $this->db->get_where('produk', ['id' => $id])->row_array();
    }



    // Fungsi untuk mengupdate produk
    public function updateProduk($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update('produk', $data);
    }

    public function hapusProduk($where = null)
    {
        $this->db->delete('produk', $where);
    }

    public function joinKategoriProduk($where)
    {
        $this->db->from('produk');
        $this->db->where($where);
        return $this->db->get();
    }
    public function getById($id)
    {
        return $this->db
            ->get_where('produk', ['id' => $id])
            ->row();
    }

}
