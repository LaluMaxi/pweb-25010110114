<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kategori extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        // Belum login: kembali ke halaman login
        if (!$this->session->userdata('user_id')) {
            redirect('auth/login');
        }

        $this->load->model('KategoriModel');
    }

    public function index()
    {
        $data['title']    = 'Data Kategori';
        $data['kategori'] = $this->KategoriModel->getAll();

        $this->load->view('layout/header', $data);
        $this->load->view('kategori/index', $data);
        $this->load->view('layout/footer');
    }

    public function create()
    {
        $this->aturan(TRUE);

        if ($this->form_validation->run()) {
            $this->KategoriModel->create($this->formulir());

            $this->session->set_flashdata('success', 'Kategori berhasil ditambahkan.');
            redirect('kategori');
        }

        $this->tampilForm('Tambah Kategori', 'kategori/create', NULL);
    }

    public function edit($id)
    {
        $kategori = $this->KategoriModel->getDetail($id);

        if (!$kategori) {
            show_404();
        }

        // is_unique hanya mengecek kalau nama diganti. Kalau tidak diganti, biarkan validasi lolos.
        $namaBaru = trim((string) $this->input->post('kategori_name'));
        $this->aturan(strcasecmp($namaBaru, $kategori['kategori_name']) !== 0);

        if ($this->form_validation->run()) {
            $this->KategoriModel->update($id, $this->formulir());

            $this->session->set_flashdata('success', 'Kategori berhasil diubah.');
            redirect('kategori');
        }

        $this->tampilForm('Ubah Kategori', 'kategori/edit/' . $id, $kategori);
    }

    public function delete($id)
    {
        // Hanya lewat POST. Dibuka dari address bar = 404
        if ($this->input->method() !== 'post' || !$this->KategoriModel->getDetail($id)) {
            show_404();
        }

        $jumlah = $this->KategoriModel->countProduk($id);

        if ($jumlah > 0) {
            $this->session->set_flashdata('error', "Kategori masih dipakai $jumlah produk.");
        } else {
            $this->KategoriModel->delete($id);
            $this->session->set_flashdata('success', 'Kategori berhasil dihapus.');
        }

        redirect('kategori');
    }

    private function aturan($cekKembar)
    {
        $nama = 'trim|required|min_length[3]|max_length[50]';
        if ($cekKembar) {
            $nama .= '|is_unique[kategori.kategori_name]';
        }

        val_message_id();
        $this->form_validation->set_rules('kategori_name', 'Nama kategori', $nama);
        $this->form_validation->set_rules('kategori_keterangan', 'Keterangan', 'trim|max_length[255]');
    }

    private function formulir()
    {
        return [
            'kategori_name'       => $this->input->post('kategori_name', TRUE),
            'kategori_keterangan' => $this->input->post('kategori_keterangan', TRUE) ?: NULL,
        ];
    }

    private function tampilForm($title, $action, $kategori)
    {
        $data = ['title' => $title, 'action' => $action, 'kategori' => $kategori];

        $this->load->view('layout/header', $data);
        $this->load->view('kategori/form', $data);
        $this->load->view('layout/footer');
    }
}