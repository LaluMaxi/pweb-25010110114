<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class KategoriModel extends CI_Model
{
    // Semua kategori beserta jumlah produknya
    public function getAll()
    {
        $this->db->select('kategori.*, COUNT(produk.produk_id) AS jumlah_produk');
        $this->db->from('kategori');
        $this->db->join('produk', 'produk.kategori_id = kategori.kategori_id', 'left');
        $this->db->group_by('kategori.kategori_id');
        return $this->db->get()->result_array();
    }

    public function getDetail($id)
    {
        return $this->db->get_where('kategori', ['kategori_id' => $id])->row_array();
    }

    public function create($data)
    {
        return $this->db->insert('kategori', $data);
    }

    public function update($id, $data)
    {
        $this->db->where('kategori_id', $id);
        return $this->db->update('kategori', $data);
    }

    public function delete($id)
    {
        $this->db->where('kategori_id', $id);
        return $this->db->delete('kategori');
    }

    // Dipakai untuk menolak hapus kategori yang masih punya produk
    public function countProduk($id)
    {
        $this->db->where('kategori_id', $id);
        return $this->db->count_all_results('produk');
    }
}