<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class ProdukModel extends CI_Model {

    // Semua produk beserta nama kategorinya (hasil JOIN)
    public function getAll()
    {
        $this->db->select('produk.*, kategori.kategori_name');
        $this->db->join('kategori', 'kategori.kategori_id = produk.kategori_id');
        $this->db->order_by('produk.produk_id', 'ASC');
        return $this->db->get('produk')->result_array();
    }

    // Satu produk berdasarkan id, lengkap dengan nama kategorinya
    public function getDetail($id)
    {
        $this->db->select('produk.*, kategori.kategori_name');
        $this->db->join('kategori', 'kategori.kategori_id = produk.kategori_id');
        $this->db->where('produk.produk_id', $id);
        return $this->db->get('produk')->row_array();
    }

    // Daftar kategori untuk pilihan di form (dropdown Select2)
    public function getKategori()
    {
        $this->db->order_by('kategori_name', 'ASC');
        return $this->db->get('kategori')->result_array();
    }

    // INSERT INTO produk (...) VALUES (...)
    public function create($data)
    {
        return $this->db->insert('produk', $data);
    }

    // UPDATE produk SET ... WHERE produk_id = $id
    public function update($id, $data)
    {
        $this->db->where('produk_id', $id);
        return $this->db->update('produk', $data);
    }

    // DELETE FROM produk WHERE produk_id = $id
    public function delete($id)
    {
        $this->db->where('produk_id', $id);
        return $this->db->delete('produk');
    }

}