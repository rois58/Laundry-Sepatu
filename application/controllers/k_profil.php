<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class k_profil extends CI_Controller {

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

        if (!empty($data['profil']->image)) {
            $image_path = FCPATH . 'assets/img/foto_profil/' . $data['profil']->image;
            if (!file_exists($image_path)) {
                $data['profil']->image = null; // Set ke null jika gambar tidak ada
            }
        }

        // Kirim data profil dan gambarPath ke view
        $data['gambarPath'] = isset($data['profil']->image) && !empty($data['profil']->image) 
            ? base_url('assets/img/foto_profil/' . $data['profil']->image) 
            : base_url('assets/img/undraw_profile.svg');

        $this->load->view('frontend/header', $data);
        $this->load->view('frontend/k_profil/profile', $data);
        $this->load->view('frontend/footer');
    }

    public function profile() {
        $kode_konsumen = $this->session->userdata('kode_konsumen'); // Pastikan ini sesuai dengan kolom di database
        $data['profil'] = $this->m_konsumen->getProfil($kode_konsumen);

        // Perbarui session dengan data profil
        $this->session->set_userdata('konsumen', (object) array(
            'nama_konsumen' => $data['profil']->nama_konsumen,
            'image' => $data['profil']->image,
            // Tambahkan data lain jika perlu
        ));

        $this->load->view('profile_view', $data);
    }

    public function getProfil($kode_konsumen) {
      $this->db->where('kode_konsumen', $kode_konsumen);
      $query = $this->db->get('konsumen'); // Sesuaikan dengan nama tabel Anda
      return $query->row(); // Mengembalikan satu baris sebagai objek
  }

  public function upload_gambar() {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['image'])) {
        $targetDir = "assets/img/foto_profil/";
        $targetFile = $targetDir . basename($_FILES["image"]["name"]);
        
        // Periksa apakah file berhasil diunggah
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile)) {
            // Simpan nama file di database
            $imageName = basename($_FILES["image"]["name"]);
            $id_konsumen = $this->session->userdata('konsumen')->id_konsumen;
            
            $this->db->set('image', $imageName);
            $this->db->where('id_konsumen', $id_konsumen);
            $this->db->update('konsumen');
            
            redirect('profil'); // Redirect ke halaman profil setelah berhasil
        } else {
            echo "Terjadi kesalahan saat mengunggah gambar.";
        }
    }
}
  
}
