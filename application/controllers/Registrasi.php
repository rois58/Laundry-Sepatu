<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Registrasi extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('User_model'); // Pastikan model User_model sudah ada
    }

    // Menampilkan halaman registrasi
    public function index()
    {
        $this->load->view('backend/register'); // Pastikan view register sudah ada
    }

    // Proses registrasi
    public function register()
    {
        $username = $this->input->post('username');
        $password = $this->input->post('password');
        $email = $this->input->post('email');
        $confirm_password = $this->input->post('confirm_password');

        // Cek apakah username sudah digunakan
        if ($this->User_model->check_username_exists($username)) {
            $this->session->set_flashdata('info', '<div class="alert alert-danger">Username sudah digunakan.</div>');
            redirect('Registrasi');
        }

        // Cek apakah email sudah digunakan
        if ($this->User_model->check_email_exists($email)) {
            $this->session->set_flashdata('info', '<div class="alert alert-danger">Email sudah digunakan.</div>');
            redirect('Registrasi');
        }

        // Validasi password
        if ($password != $confirm_password) {
            $this->session->set_flashdata('info', '<div class="alert alert-danger">Password tidak cocok.</div>');
            redirect('Registrasi');
        } else {
            // Data untuk disimpan ke database
            $data = [
                'username' => $username,
                'password' => password_hash($password, PASSWORD_BCRYPT), // Enkripsi password
                'email' => $email,
            ];

            // Simpan data ke database melalui model
            if ($this->User_model->insert_user($data)) {
                $this->session->set_flashdata('info', '<div class="alert alert-success">Registrasi berhasil! Silakan login.</div>');
                redirect('panel');
            } else {
                $this->session->set_flashdata('info', '<div class="alert alert-danger">Registrasi gagal, coba lagi.</div>');
                redirect('Registrasi');
            }
        }
    }
}
