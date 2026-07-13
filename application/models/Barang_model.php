<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Barang_model extends CI_Model {

    // Menampilkan semua data
    public function tampil_data()
    {
        return $this->db->get('barang');
    }

    // Menambah data
    public function insert_data($data)
    {
        return $this->db->insert('barang', $data);
    }

    // Menghitung jumlah barang
    public function jumlah_barang()
    {
        return $this->db->count_all('barang');
    }

    // Mengambil data berdasarkan ID
    public function edit_data($where, $table)
    {
        return $this->db->get_where($table, $where);
    }

    // Mengupdate data
    public function update_data($where, $data, $table)
    {
        $this->db->where($where);
        return $this->db->update($table, $data);
    }

    // Menghapus data
    public function hapus_data($where, $table)
    {
        $this->db->where($where);
        return $this->db->delete($table);
    }
}