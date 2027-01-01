<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Produk extends CI_Controller {

    // Folder penyimpanan gambar. FCPATH = folder utama project
    private $folderGambar = FCPATH . 'assets/img/produk/';

    public function __construct()
    {
        parent::__construct();

        $this->load->model('ProdukModel');

        // Belum login? Arahkan ke halaman login
        if (!$this->session->userdata('user_id')) {
            redirect('auth/login');
        }
    }

    public function index()
    {
        $data['title']  = 'Data Produk';
        $data['produk'] = $this->ProdukModel->getAll();

        $this->load->view('layout/header', $data);
        $this->load->view('produk/index', $data);
        $this->load->view('layout/footer');
    }

    public function detail($produk_id)
    {
        $produk = $this->ProdukModel->getDetail($produk_id);

        // Id tidak ditemukan: halaman 404
        if (!$produk) {
            show_404();
        }

        $data['title']  = 'Detail Produk';
        $data['produk'] = $produk;

        $this->load->view('layout/header', $data);
        $this->load->view('produk/detail', $data);
        $this->load->view('layout/footer');
    }

    public function create()
    {
        $this->aturan('required|alpha_numeric|max_length[10]|is_unique[produk.produk_kode]');

        $errorGambar = '';

        // Form dikirim dan lolos validasi: unggah gambar, lalu simpan
        if ($this->form_validation->run()) {
            $formulir    = $this->formulir();
            $errorGambar = $this->unggahGambar($formulir);

            if (!$errorGambar) {
                $this->ProdukModel->create($formulir);

                $this->session->set_flashdata('success', 'Produk berhasil ditambahkan.');
                redirect('produk');
            }
        }

        // Dibuka pertama kali, validasi gagal, atau gambar ditolak: tampilkan form
        $data['title']        = 'Tambah Produk';
        $data['action']       = 'produk/create';
        $data['produk']       = NULL;
        $data['kategori']     = $this->ProdukModel->getKategori();
        $data['error_gambar'] = $errorGambar;

        $this->load->view('layout/header', $data);
        $this->load->view('produk/form', $data);
        $this->load->view('layout/footer');
    }

    public function edit($produk_id)
    {
        $produk = $this->ProdukModel->getDetail($produk_id);

        if (!$produk) {
            show_404();
        }

        // Kode produk hanya dicek kembar kalau kodenya diganti
        $aturanKode = 'required|alpha_numeric|max_length[10]';
        if ($this->input->post('produk_kode') !== $produk['produk_kode']) {
            $aturanKode .= '|is_unique[produk.produk_kode]';
        }
        $this->aturan($aturanKode);

        $errorGambar = '';

        if ($this->form_validation->run()) {
            $formulir    = $this->formulir();
            $errorGambar = $this->unggahGambar($formulir);

            if (!$errorGambar) {
                $this->ProdukModel->update($produk_id, $formulir);

                // Ada gambar baru: file gambar lama tidak dipakai lagi
                if (isset($formulir['produk_gambar'])) {
                    $this->hapusGambar($produk['produk_gambar']);
                }

                $this->session->set_flashdata('success', 'Produk berhasil diubah.');
                redirect('produk/detail/' . $produk_id);
            }
        }

        $data['title']        = 'Ubah Produk';
        $data['action']       = 'produk/edit/' . $produk_id;
        $data['produk']       = $produk;
        $data['kategori']     = $this->ProdukModel->getKategori();
        $data['error_gambar'] = $errorGambar;

        $this->load->view('layout/header', $data);
        $this->load->view('produk/form', $data);
        $this->load->view('layout/footer');
    }

    public function delete($produk_id)
    {
        $produk = $this->ProdukModel->getDetail($produk_id);

        // Hapus hanya boleh lewat form (POST), bukan dengan membuka URL
        if ($this->input->method() !== 'post' || !$produk) {
            show_404();
        }

        // Hapus barisnya dulu, lalu file gambarnya
        $this->ProdukModel->delete($produk_id);
        $this->hapusGambar($produk['produk_gambar']);

        $this->session->set_flashdata('success', 'Produk berhasil dihapus.');
        redirect('produk');
    }

    // Aturan validasi, dipakai bersama oleh create() dan edit()
    private function aturan($aturanKode)
    {
        $kategoriId = array_column($this->ProdukModel->getKategori(), 'kategori_id');

        $this->form_validation->set_rules('produk_kode', 'Kode produk', $aturanKode);
        $this->form_validation->set_rules('produk_name', 'Nama produk', 'required|min_length[3]|max_length[100]');
        $this->form_validation->set_rules('kategori_id', 'Kategori', 'required|in_list[' . implode(',', $kategoriId) . ']');
        $this->form_validation->set_rules('produk_harga', 'Harga', 'required|integer|greater_than[0]');
        $this->form_validation->set_rules('produk_stok', 'Stok', 'required|integer|greater_than_equal_to[0]');
        $this->form_validation->set_rules('produk_kondisi', 'Kondisi', 'required|in_list[baru,bekas]');
        $this->form_validation->set_rules('produk_deskripsi', 'Deskripsi', 'max_length[5000]');
        $this->form_validation->set_rules('produk_status', 'Status', 'required|in_list[0,1]');

        // Pesan error berbahasa Indonesia, dari helper buatan sendiri
        val_message_id();
    }

    // Ambil isian form yang sudah lolos validasi
    private function formulir()
    {
        // TRUE = saring script berbahaya (XSS) dari HTML buatan editor
        $deskripsi = $this->input->post('produk_deskripsi', TRUE);

        return [
            'produk_kode'      => $this->input->post('produk_kode', TRUE),
            'produk_name'      => $this->input->post('produk_name', TRUE),
            'kategori_id'      => $this->input->post('kategori_id'),
            'produk_harga'     => $this->input->post('produk_harga'),
            'produk_stok'      => $this->input->post('produk_stok'),
            'produk_kondisi'   => $this->input->post('produk_kondisi'),
            'produk_deskripsi' => trim(strip_tags($deskripsi)) ? $deskripsi : NULL,
            'produk_status'    => $this->input->post('produk_status'),
        ];
    }

    // Simpan gambar ke folder, lalu catat namanya di $formulir.
    // Mengembalikan pesan error, atau teks kosong kalau berhasil / tidak ada gambar
    private function unggahGambar(&$formulir)
    {
        if (empty($_FILES['produk_gambar']['name'])) {
            return '';
        }

        // Buat folder tujuan kalau belum ada
        if (!is_dir($this->folderGambar)) {
            mkdir($this->folderGambar, 0755, TRUE);
        }

        $this->load->library('upload', [
            'upload_path'   => $this->folderGambar,
            'allowed_types' => 'jpg|jpeg|png',
            'max_size'      => 2048,   // KB (2 MB)
            'encrypt_name'  => TRUE,   // nama file acak, tidak saling menimpa
        ]);

        if (!$this->upload->do_upload('produk_gambar')) {
            return 'Gambar gagal diunggah. ' . $this->upload->display_errors('', '');
        }

        $formulir['produk_gambar'] = $this->upload->data('file_name');
        return '';
    }

    // Hapus file gambar dari folder, kalau ada
    private function hapusGambar($gambar)
    {
        if ($gambar && is_file($this->folderGambar . basename($gambar))) {
            unlink($this->folderGambar . basename($gambar));
        }
    }

}