<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Paket extends CI_Controller {

  public function __construct() {
    parent::__construct();
    $this->load->model('m_paket');
    $this->load->library('upload');  // Load library upload
  }

  public function index() {
    $isi['content'] = 'backend/paket/v_paket.php';
    $isi['judul'] = 'Daftar Data Paket';
    $isi['data'] = $this->m_paket->getDataPaket();
    $this->load->view('backend/dashboard', $isi);
  }

  public function tambah() { 
    $isi['content'] = 'backend/paket/t_paket.php';
    $isi['judul'] = 'Form Tambah Paket';
    $isi['kode_paket'] = $this->m_paket->generate_kode_paket();
    $this->load->view('backend/dashboard', $isi);
  }

  public function simpan() {
    // Menangani upload foto
    $config['upload_path'] = './assets/img/paket/';  // Folder untuk menyimpan foto
    $config['allowed_types'] = 'jpg|jpeg|png|gif';  // Tipe file yang diperbolehkan
    $config['max_size'] = 2048;  // Maksimum ukuran file (dalam KB)

    $this->upload->initialize($config);

    if ($this->upload->do_upload('f_paket')) {  // Jika upload berhasil
      $file_data = $this->upload->data();
      $foto = $file_data['file_name'];  // Nama file yang diupload

      // Menyimpan data paket ke database termasuk nama foto
      $data = array(
        'kode_paket' => $this->input->post('kode_paket'),
        'nama_paket' => $this->input->post('nama_paket'),
        'harga_paket' => $this->input->post('harga_paket'),
        'f_paket' => $foto  // Menyimpan nama file foto
      );

      $this->db->insert('paket', $data);  // Insert data paket

      // Menampilkan notifikasi dan redirect
      $this->session->set_flashdata('info', 'Data Paket Berhasil di Simpan');
      redirect('paket');
    } else {
      // Jika upload gagal
      $this->session->set_flashdata('info', 'Gagal Upload Foto');
      redirect('paket/tambah');
    }
  }

  public function edit($kode_paket) {
    $isi['content'] = 'backend/paket/e_paket.php';
    $isi['judul'] = 'Form Edit Paket';
    $isi['data'] = $this->m_paket->edit($kode_paket);
    $this->load->view('backend/dashboard', $isi); 
  }

  public function update() {
    $kode_paket = $this->input->post('kode_paket');
    $data = array(
        'kode_paket' => $this->input->post('kode_paket'),
        'nama_paket' => $this->input->post('nama_paket'),
        'harga_paket' => $this->input->post('harga_paket'),
    );

    // Menangani upload foto jika ada
    if ($_FILES['f_paket']['name'] != '') {
        // Config upload foto
        $config['upload_path'] = './assets/img/paket/';
        $config['allowed_types'] = 'jpg|jpeg|png|gif';
        $config['max_size'] = 2048;

        $this->upload->initialize($config);

        if ($this->upload->do_upload('f_paket')) {
            $file_data = $this->upload->data();
            $data['f_paket'] = $file_data['file_name'];  // Menyimpan nama file foto

            // Hapus foto lama jika ada
            $old_image = $this->input->post('old_f_paket'); // Ambil nama foto lama dari input hidden
            if ($old_image) {
                unlink('./assets/img/paket/' . $old_image); // Hapus foto lama
            }
        } else {
            // Jika upload gagal
            $this->session->set_flashdata('info', 'Gagal Upload Foto');
            redirect('paket/edit/'.$kode_paket);
        }
    } else {
        // Jika foto tidak diubah, pakai foto lama
        $data['f_paket'] = $this->input->post('old_f_paket');
    }

    // Update data paket ke database
    $this->m_paket->update($kode_paket, $data);

    // Notifikasi dan redirect
    $this->session->set_flashdata('info', 'Data Paket Berhasil di Update');
    redirect('paket');
}




  public function delete($kode_paket) {
    $this->m_paket->delete($kode_paket);
    $this->session->set_flashdata('info', 'Data Paket Berhasil di Hapus');
    redirect('paket');
  }
}
