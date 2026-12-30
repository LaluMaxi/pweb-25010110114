<?php
defined('BASEPATH') OR exit('No direct script access allowed');

// Pesan error form_validation dalam bahasa Indonesia.
// Panggil sekali di controller sebelum form_validation->run()
function val_message_id()
{
    $CI =& get_instance();

    $CI->form_validation->set_message([
        'required'              => '{field} wajib diisi.',
        'numeric'               => '{field} hanya boleh berisi angka.',
        'integer'               => '{field} harus berupa angka bulat.',
        'alpha_numeric'         => '{field} hanya boleh berisi huruf dan angka.',
        'min_length'            => '{field} minimal {param} karakter.',
        'max_length'            => '{field} maksimal {param} karakter.',
        'valid_email'           => '{field} tidak valid.',
        'is_unique'             => '{field} sudah terdaftar.',
        'in_list'               => '{field} tidak valid.',
        'greater_than'          => '{field} harus lebih dari {param}.',
        'greater_than_equal_to' => '{field} minimal {param}.',
        'less_than_equal_to'    => '{field} maksimal {param}.',
    ]);
}