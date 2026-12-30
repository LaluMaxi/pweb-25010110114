<?php
defined('BASEPATH') OR exit('No direct script access allowed');

// Alamat gambar produk. Tanpa gambar (atau file hilang), pakai gambar bawaan
function gambar_url($nama)
{
    if ($nama && is_file(FCPATH . 'assets/img/produk/' . basename($nama))) {
        return base_url('assets/img/produk/' . $nama);
    }

    return base_url('assets/img/default.svg');
}