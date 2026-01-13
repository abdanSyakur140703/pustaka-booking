<?php
defined('BASEPATH') or exit('No direct script access allowed');

class ModelEvent extends CI_Model
{
    //manajemen buku
    public function getEvent()
    {
        return $this->db->get('events');
    }

    public function getLimitEvent()
    {
        $this->db->limit(5);
        return $this->db->get('events');
    }

    public function EventWhere($where)
    {
        return $this->db->get_where('events', $where);
    }

    public function getEventById($id) {
        return $this->db->get_where('events', ['id_event' => $id])->row_array();
    }

    public function simpanEvent($data = null)
    {
        $this->db->insert('events',$data);
    }

    public function updateEvent($where = null, $data = null)
    {
        $this->db->update('events', $data, $where);
    }
    
    public function hapusEvent($where = null)
    {
        $this->db->delete('events', $where);
    }

    public function getTotalEvent() {
        return $this->db->count_all('events'); // Menghitung total baris pada tabel 'buku'
    }
    public function joinKategoriEvent($where)
    {
        $this->db->from('events');
        $this->db->where($where);
        return $this->db->get();
    }
}