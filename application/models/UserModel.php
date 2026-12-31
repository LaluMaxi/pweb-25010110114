<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class UserModel extends CI_Model {

    // Ambil satu user berdasarkan email
    public function getByEmail($email)
    {
        $this->db->where('user_email', $email);
        return $this->db->get('users')->row_array();
    }

}