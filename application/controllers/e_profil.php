<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class e_profil extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('m_konsumen');
    }

    public function index() {
        $kode_konsumen = $this->session->userdata('konsumen')->kode_konsumen;
        if (empty($kode_konsumen)) {
            show_error('Kode konsumen tidak ditemukan.');
        }
        $data['profil'] = $this->m_konsumen->getProfil($kode_konsumen);
        $this->load->view('frontend/header');
        $this->load->view('frontend/k_profil/edit_profile', $data);
        $this->load->view('frontend/footer');
    }

    public function update_profil() {
        $kode_konsumen = $this->session->userdata('konsumen')->kode_konsumen;
        if (empty($kode_konsumen)) {
            show_error('Kode konsumen tidak ditemukan.');
        }

        $data = [
            'nama_konsumen' => $this->input->post('nama_konsumen'),
            'alamat_konsumen' => $this->input->post('alamat_konsumen'),
            'no_telp' => $this->input->post('no_telp')
        ];

        // Periksa apakah ada gambar yang diunggah
        if (!empty($_FILES['image']['name'])) {
            $config['upload_path'] = './assets/img/foto_profil/';
            $config['allowed_types'] = 'jpg|jpeg|png|gif';
            $config['max_size'] = 2048; // Maksimal ukuran dalam KB
            $config['file_name'] = 'profil_' . $kode_konsumen;

            $this->load->library('upload', $config);

            if ($this->upload->do_upload('image')) {
                $upload_data = $this->upload->data();
                $data['image'] = $upload_data['file_name'];

                // Hapus gambar lama jika ada
                if (!empty($this->input->post('old_image')) && file_exists('assets/img/foto_profil/' . $this->input->post('old_image'))) {
                    unlink('./assets/img/foto_profil/' . $this->input->post('old_image'));
                }
            } else {
                $this->session->set_flashdata('error', $this->upload->display_errors());
                redirect('e_profil');
                return;
            }
        }

        $update = $this->m_konsumen->updateProfil($kode_konsumen, $data);

        if ($update) {
            $this->session->set_flashdata('message', 'Profil berhasil diperbarui.');
            redirect('e_profil');
        } else {
            $this->session->set_flashdata('error', 'Gagal memperbarui profil.');
            redirect('e_profil');
        }
    }
}
?>
