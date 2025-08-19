<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class dashboard extends CI_Controller{

  public function __construct()
  {
    parent::__construct();
    $this->load->model('m_dashboard');
    $this->load->model('m_profil');
    

    $id_user = $this->session->userdata('id_user');
    $profil = $this->m_profil->get_profil($id_user);
    $this->session->set_userdata('user_profil', $profil);
  }

  public function index()
  { 
      // Ambil id_user dari session 
      $id_user = $this->session->userdata('id_user');
      
      // Ambil data profil pengguna dari model m_profil
      $profil = $this->m_profil->get_profil($id_user); // Mendapatkan data profil berdasarkan id_user
  
      $this->m_squrity->getSqurity();
  
      $isi['profil'] = $profil; // Kirim profil ke view
      $isi['content'] = 'backend/home';
      $isi['judul'] = 'dashboard';
      $isi['total_konsumen'] = $this->m_dashboard->total_konsumen();
      $isi['transaksi_baru'] = $this->m_dashboard->transaksi_baru();
      $isi['total_transaksi'] = $this->m_dashboard->total_transaksi();
      
      $this->load->view('backend/dashboard', $isi);  
  }
  
}