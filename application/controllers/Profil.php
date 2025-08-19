<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Profil extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('m_profil');
        if (!$this->session->userdata('id_user')) {
            redirect('panel'); // Redirect jika belum login
        }
    }

    public function index()
    {
        // Ambil id_user dari session
        $id_user = $this->session->userdata('id_user');
        
        // Debugging session (hapus jika tidak diperlukan)
        // var_dump($this->session->userdata());
        // exit;

        // Dapatkan data profil dari database
        $data['profil'] = $this->m_profil->get_profil($id_user);
        $data['content'] = 'backend/user/profil';
        $data['judul'] = 'Profil';

        $this->load->view('backend/dashboard', $data);
    }

    public function update()
    {
        $id_user = $this->session->userdata('id_user');
        $data = [
            'username' => $this->input->post('username'),
            'email' => $this->input->post('email'),
        ];
    
        // Proses upload file
        if (!empty($_FILES['foto_profil']['name'])) {
            $config['upload_path'] = './assets/img/foto_profil/';  // Ganti path sesuai dengan folder kamu
            $config['allowed_types'] = 'jpg|jpeg|png|gif';
            $config['max_size'] = 2048;
            $config['file_name'] = 'profil_' . $id_user;
    
            $this->load->library('upload', $config);
    
            if ($this->upload->do_upload('foto_profil')) {
                $data['foto_profil'] = $this->upload->data('file_name');
            } else {
                $this->session->set_flashdata('error', $this->upload->display_errors());
                redirect('profil');
            }
        }
    
        // Update data profil di database
        if ($this->m_profil->update_profil($id_user, $data)) {
            $this->session->set_flashdata('success', 'Profil berhasil diperbarui');
    
            // Update session dengan data terbaru
            $this->session->set_userdata('username', $this->input->post('username')); // Update username
            if (isset($data['foto_profil'])) {
                $this->session->set_userdata('user_profil', ['foto_profil' => $data['foto_profil']]); // Update foto profil
            }
        } else {
            $this->session->set_flashdata('error', 'Gagal memperbarui profil');
        }
    
        redirect('profil');
    }
    
    

}
