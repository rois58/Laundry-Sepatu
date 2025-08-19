<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Login extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->library('session');
        $this->load->model('m_login');
    }

    public function index()
    {
        // Jika ada form login yang disubmit
        if ($this->input->post()) {
            $password = $this->input->post('password');
            $login_input = $this->input->post('login_input'); // Menggunakan 'login_input' untuk menampung username/email

            // Proses login melalui model
            $user = $this->m_login->proses_login($login_input, $password);

            if ($user) {
                // Set session jika login berhasil
                $this->session->set_userdata('id_user', $user->id_user); // Simpan ID user
                $this->session->set_userdata('username', $user->username);

                // Redirect ke dashboard
                redirect('dashboard');
            } else {
                // Jika login gagal
                $this->session->set_flashdata('info', '<div class="alert alert-danger" role="alert">Login Gagal! Username, Email, atau password salah.</div>');
                redirect('panel'); // Redirect kembali ke halaman login
            }
        }

        // Tampilkan halaman login
        $this->load->view('login');
    }

    public function logout()
    {
        $this->session->sess_destroy(); // Hapus semua session
        redirect('panel'); // Redirect ke halaman login
    }
}
