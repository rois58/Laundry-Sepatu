<?php
defined('BASEPATH') or exit('No direct script access allowed');

class User_model extends CI_Model
{
    // Menyimpan data user ke database
    public function insert_user($data)
    {
        return $this->db->insert('user', $data);
    }

    // Mengecek apakah username sudah digunakan
    public function check_username_exists($username)
    {
        $this->db->where('username', $username);
        $query = $this->db->get('user');
        return $query->num_rows() > 0; // Mengembalikan true jika username sudah ada
    }

    // Mengecek apakah email sudah digunakan
    public function check_email_exists($email)
    {
        $this->db->where('email', $email);
        $query = $this->db->get('user');
        return $query->num_rows() > 0; // Mengembalikan true jika email sudah ada
    }
}
