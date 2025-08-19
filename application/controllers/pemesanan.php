<?php
class Pemesanan extends CI_Controller {


    public function __construct()
    {
      parent::__construct();
      $this->load->model('m_transaksi');

      if (!$this->session->userdata('konsumen')) {
        $this->session->set_flashdata('error', 'Anda harus login terlebih dahulu untuk mengakses menu pemesanan.');
        redirect('konsumen/login'); // Ganti 'login' dengan route halaman login Anda
    }
    }

    public function index()
    {
        $data['judul'] = 'Form Pemesanan'; // Judul Halaman
        $data['kode_transaksi'] = $this->m_transaksi->generateKode(); // Kode Transaksi (generate dari model)
        $data['konsumen'] = $this->db->get('konsumen')->result(); // Data Konsumen
        $data['nama_konsumen'] = $this->session->userdata('konsumen')->nama_konsumen; // Ambil nama konsumen dari sesi
        $data['paket'] = $this->db->get('paket')->result(); // Data Paket Laundry

        $data['konsumen'] = $this->session->userdata('konsumen'); 

    
        // Load view dengan data yang lengkap
        $this->load->view('frontend/header');
        $this->load->view('frontend/t_transaksi', $data);
        $this->load->view('frontend/footer');
    }
    

    public function tambah()
    {
        $isi['content'] = 'backend/transaksi/t_transaksi';
        $isi['judul'] = 'Form Tambah Transaksi';
        $isi['kode_transaksi'] = $this->m_transaksi->generateKode();
        $isi['konsumen'] = $this->db->get('konsumen')->result();
        $isi['paket'] = $this->db->get('paket')->result();
    }

    public function getHargaPaket()
  {
    $kode_paket = $this->input->post('kode_paket');
    $data = $this->m_transaksi->getHargaPaket($kode_paket);
    echo json_encode($data);
  }

  public function simpan()
  {
    $data = array(
      'kode_transaksi' => $this->input->post('kode_transaksi'),
      'kode_konsumen' => $this->input->post('kode_konsumen'),
      'kode_paket' => $this->input->post('kode_paket'),
      'tgl_masuk' => $this->input->post('tgl_masuk'),
      'tgl_ambil' => '',
      'jumlah_sepatu' => $this->input->post('jumlah_sepatu'),
      'grand_total' => $this->input->post('grand_total'),
      'bayar' => $this->input->post('bayar'),
      'status' => $this->input->post('status')
    );

    $query = $this->db->insert('transaksi', $data);
    if ($query = true){
      $this->session->set_flashdata('info', 'Data transaksi Berhasil');
      redirect('transaksi/tambah', 'refresh');
    }

  }


}
