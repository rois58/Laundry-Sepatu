<?php defined('BASEPATH') or exit('No direct script access allowed');

class M_Profil extends CI_Model
{
    public function get_profil($id_user)
    {
        $this->db->where('id_user', $id_user);
        return $this->db->get('user')->row_array(); // Mengambil satu baris data
    }

    public function update_profil($id_user, $data)
    {
        $this->db->where('id_user', $id_user);
        return $this->db->update('user', $data); // Mengupdate data
    }
}
