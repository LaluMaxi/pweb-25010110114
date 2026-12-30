<?php
defined('BASEPATH') OR exit('No direct script access allowed');

// Format angka menjadi rupiah, contoh: 1250000 menjadi "Rp 1.250.000"
function rupiah($angka)
{
    return 'Rp ' . number_format((int) $angka, 0, ',', '.');
}