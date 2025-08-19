<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pemesanan_model extends CI_Model {

    public function insert($data) {
        return $this->db->insert('konsumen', $data);
    }

    public function isKodeExist($kode) {
      $this->db->where('kode_konsumen', $kode);
      $query = $this->db->get('konsumen');
      return $query->num_rows() > 0;
  }
}
