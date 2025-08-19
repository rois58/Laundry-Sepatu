<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class m_cek_laundry extends CI_Model{

  public function cek_status_by_konsumen($kode_konsumen)
  {
    $this->db->select('*');
    $this->db->from('transaksi');
    $this->db->join('konsumen', 'transaksi.kode_konsumen = konsumen.kode_konsumen');
    $this->db->join('paket', 'transaksi.kode_paket = paket.kode_paket');
    $this->db->where('transaksi.kode_konsumen', $kode_konsumen);
    return $this->db->get()->result();
  }
  
}
