<?php
class Home extends CI_Controller {
  public function __construct() {
    parent::__construct();
    // Load model Paket
    $this->load->model('m_paket');
  }

  public function index() {
    // Ambil data paket dari model
    $data['paket'] = $this->m_paket->getDataPaket();

    // Memuat view dengan data paket
    $this->load->view('frontend/header');
    $this->load->view('frontend/home', $data);  // Kirim data paket ke view
    $this->load->view('frontend/footer');
  }
}
?>
