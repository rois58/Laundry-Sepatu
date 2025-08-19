<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class cek_laundry extends CI_Controller {

  public function __construct()
  {
    parent::__construct();
    $this->load->model('m_cek_laundry');
    if (!$this->session->userdata('konsumen')) {
      redirect('konsumen/login'); // Redirect ke halaman login jika belum login
    }
  }

  public function index()
  {
    // Ambil data konsumen dari session
    $konsumen = $this->session->userdata('konsumen');

    // Ambil kode_konsumen dari session
    $kode_konsumen = $konsumen->kode_konsumen;

    // Ambil data transaksi berdasarkan kode_konsumen
    $isi['data'] = $this->m_cek_laundry->cek_status_by_konsumen($kode_konsumen);

    // Load view
    $this->load->view('frontend/header');
    $this->load->view('frontend/cek_laundry', $isi);
    $this->load->view('frontend/footer');
  }
}
