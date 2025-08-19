<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_login extends CI_Model
{
    public function proses_login($login_input, $password)
    {
        // Cek apakah input yang dimasukkan adalah email atau username
        if (filter_var($login_input, FILTER_VALIDATE_EMAIL)) {
            // Jika input adalah email
            $this->db->where('email', $login_input);
        } else {
            // Jika input adalah username
            $this->db->where('username', $login_input);
        }

        $query = $this->db->get('user');

        // Validasi login
        if ($query->num_rows() > 0) {
            $row = $query->row(); // Ambil data pengguna
            // Verifikasi password
            if (password_verify($password, $row->password)) {
                return $row; // Jika password valid, return data pengguna
            }
        }

        return false; // Jika username atau email tidak ditemukan atau password salah
    }
}
    
