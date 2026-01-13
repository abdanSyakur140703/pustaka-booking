<?php
defined('BASEPATH') or exit('No direct script access allowed');

class ModelMembership extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    // Mengambil harga membership dari tabel
    public function get_membership_price()
    {
        $this->db->select('harga'); // Ganti 'price' dengan nama kolom harga di tabel Anda
        $this->db->from('membership'); // Ganti 'membership' dengan nama tabel Anda
        $query = $this->db->get();
        $result = $query->row();
        return $result ? $result->harga : 0; // Mengembalikan harga, default 0 jika tidak ditemukan
    }
    public function getMembership()
    {
        $this->db->select('*'); // Mengambil semua kolom dari tabel membership
        $this->db->from('membership'); // Nama tabel membership
        $query = $this->db->get();
        return $query->result_array(); // Mengembalikan data dalam bentuk array
    }
    public function updateMembershipPrice($newPrice)
    {
        $this->db->set('harga', $newPrice);
        $this->db->set('tanggal_input', time()); // ← hanya ini tambahan
        $this->db->where('id_membership', 1);
        $this->db->update('membership');

        return $this->db->affected_rows();
    }

}
