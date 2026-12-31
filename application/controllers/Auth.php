<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct()
    {
        parent::__construct();

        $this->load->model('UserModel');
    }

    public function login()
    {
        // Sudah login? Langsung ke halaman kategori
        if ($this->session->userdata('user_id')) {
            redirect('kategori');
        }

        // Form dikirim (POST): cek email dan password
        if ($this->input->method() === 'post') {
            $email    = $this->input->post('email', TRUE);
            $password = $this->input->post('password');

            $user = $this->UserModel->getByEmail($email);

            if ($user && password_verify($password, $user['user_password'])) {
                // Ganti session ID setelah login berhasil
                $this->session->sess_regenerate(TRUE);

                // Simpan seperlunya saja, jangan simpan password
                $this->session->set_userdata([
                    'user_id'   => $user['user_id'],
                    'user_name' => $user['user_name'],
                ]);

                redirect('kategori');
            }

            // Email tidak terdaftar dan password salah dibalas pesan yang sama
            $this->session->set_flashdata('error', 'Email atau password salah.');
            redirect('auth/login');
        }

        // Dibuka biasa (GET): tampilkan form login
        $this->load->view('auth/login');
    }

    public function logout()
    {
        $this->session->sess_destroy();

        redirect('auth/login');
    }

}