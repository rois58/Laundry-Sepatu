<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class m_konsumen extends CI_Model{

  public function generateKodeKonsumen() {
    $this->db->select('RIGHT(konsumen.kode_konsumen, 3) as kode', FALSE);
    $this->db->order_by('kode_konsumen', 'desc');
    $this->db->limit(1);
    $query = $this->db->get('konsumen');
    if ($query->num_rows() > 0) {
       $data = $query->row();
       $kode = intval($data->kode) + 1;
    } else {
       $kode = 1;
    }
    
    $kodemax = str_pad($kode, 3, "0", STR_PAD_LEFT);
    $kodejadi = '' . $kodemax;
 
    // Cek apakah kode sudah ada di database
    while ($this->isKodeExist($kodejadi)) {
       $kode++;
       $kodemax = str_pad($kode, 3, "0", STR_PAD_LEFT);
       $kodejadi = '' . $kodemax;
    }
 
    return $kodejadi;
 }

  public function isKodeExist($kode)
  {
      $query = $this->db->get_where('konsumen', ['kode_konsumen' => $kode]);
      return $query->num_rows() > 0;  // Mengembalikan true jika kode ada, false jika tidak
  }   

  public function getALLDataKonsumen()
  {
    return $this->db->get('konsumen')->result();
  }

  public function edit($id)
  {
    $this->db->select('*');
    $this->db->from('konsumen');
    $this->db->where('kode_konsumen', $id);
    return $this->db->get()->row_array();
  }

  public function update($kode_konsumen, $data)
  {
    $this->db->where('kode_konsumen', $kode_konsumen);
    $this->db->update('konsumen', $data);
  }

  public function delete($id)
  {
    $this->db->where('kode_konsumen', $id);
    $this->db->delete('konsumen');
  }

  public function tambah_konsumen()
  {
      // Generate kode konsumen unik
      $kode_konsumen = $this->generateKodeKonsumen();
  
      // Data konsumen
      $data = [
          'kode_konsumen' => $kode_konsumen,
          'nama_konsumen' => $this->input->post('nama_konsumen'),
          'k_email' => $this->input->post('k_email'),
          'alamat_konsumen' => $this->input->post('alamat_konsumen'),
          'no_telp' => $this->input->post('no_telp'),
      ];
  
      // Simpan ke database
      if ($this->db->insert('konsumen', $data)) {
          $this->session->set_flashdata('success', 'Konsumen berhasil ditambahkan!');
          redirect('konsumen');
      } else {
          $this->session->set_flashdata('error', 'Terjadi kesalahan, coba lagi!');
          redirect('konsumen/tambah');
      }
  }
  

  // Ambil semua data konsumen
  public function get_all_konsumen()
  {
      return $this->db->get('konsumen')->result();
  }

  // Cek apakah email sudah terdaftar
  public function cek_email($email)
  {
      return $this->db->get_where('konsumen', ['k_email' => $email])->row();
  }

  public function insert_konsumen($data)
  {
      return $this->db->insert('konsumen', $data); // Simpan data ke tabel konsumen
  }

  public function getProfil($kode_konsumen)
  {
    return $this->db->get_where('konsumen', ['kode_konsumen' => $kode_konsumen])->row();
  }

  public function updateProfil($kode_konsumen, $data) {
    $this->db->where('kode_konsumen', $kode_konsumen);
    return $this->db->update('konsumen', $data);
}


}