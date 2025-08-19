<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class konsumen extends CI_Controller{

  public function __construct()
  {
    parent::__construct();
    $this->load->model('m_konsumen');
  }
  
  public function index()
  {
    $isi['content'] = 'backend/konsumen/v_konsumen';
    $isi['judul'] = 'Data Konsumen';
    $isi['data'] = $this->m_konsumen->getALLDataKonsumen();
    $this->load->view('backend/dashboard', $isi); 

  }
  public function tambah()
  {
    $isi['content'] = 'backend/konsumen/t_konsumen';
    $isi['content'] = 'frontend/pemesanan';
    $isi['judul'] = 'Form Tambah Konsumen';
    $isi['kode_konsumen'] = $this->m_konsumen->generateKodeKonsumen();
    $this->load->view('backend/dashboard', $isi); 

  }

  public function simpan()
  {
    $data = array(
      'kode_konsumen' => $this->input->post('kode_konsumen'),
      'nama_konsumen' => $this->input->post('nama_konsumen'),
      'alamat_konsumen' => $this->input->post('alamat_konsumen'),
      'no_telp' => $this->input->post('no_telp'),
    );
    $quary = $this->db->insert('konsumen', $data);
    if ($quary = true) {
      $this->session->set_flashdata('info','Data masuk cuy');
      redirect('konsumen');
    }
  }

  public function edit($id)
  {
    $isi['content'] = 'backend/konsumen/e_konsumen';
    $isi['judul'] = 'Form Edit Konsumen';
    $isi['konsumen'] = $this->m_konsumen->edit($id);
    //var_dump($isi['konsumen']);
    $this->load->view('backend/dashboard', $isi); 

  }

  public function update()
  {
    $kode_konsumen = $this->input->post('kode_konsumen');
    $data = array(
      'kode_konsumen' => $this->input->post('kode_konsumen'),
      'nama_konsumen' => $this->input->post('nama_konsumen'),
      'alamat_konsumen' => $this->input->post('alamat_konsumen'),
      'no_telp' => $this->input->post('no_telp'),
    );
    $quary = $this->m_konsumen->update($kode_konsumen, $data);
    if ($quary = true) {
      $this->session->set_flashdata('info','Data Berhasil Di Update cuy');
      redirect('konsumen');
    }
  }

  public function delete($id)
  {
    $quary = $this->m_konsumen->delete($id);
    if ($quary = true) {
      $this->session->set_flashdata('info','Data Berhasil Di Musnahkan cuy');
      redirect('konsumen');
    }
  }

  public function register()
  {
      $this->load->view('frontend/register_konsumen');
  }

  // Proses penyimpanan data registrasi
  public function simpan_register()
  {
        // Ambil data dari form
        $nama_konsumen = $this->input->post('nama_konsumen');
        $email = $this->input->post('k_email');
        $password = $this->input->post('password');
        $confirm_password = $this->input->post('confirm_password');
        $alamat_konsumen = $this->input->post('alamat_konsumen');
        $no_telp = $this->input->post('no_telp');

        // Cek apakah email sudah digunakan
        if ($this->m_konsumen->cek_email($email)) {
            $this->session->set_flashdata('info', '<div class="alert alert-danger">Email sudah digunakan.</div>');
            redirect('konsumen/register');
        }

        // Validasi password
        if ($password != $confirm_password) {
            $this->session->set_flashdata('info', '<div class="alert alert-danger">Password tidak cocok.</div>');
            redirect('konsumen/register');
        } else {
            // Hash password sebelum disimpan
            $hashed_password = password_hash($password, PASSWORD_BCRYPT);

            // Data untuk disimpan ke database
            $data = [
                'nama_konsumen' => $nama_konsumen,
                'k_email' => $email,
                'password' => $hashed_password, // Password sudah di-hash
                'alamat_konsumen' => $alamat_konsumen,
                'no_telp' => $no_telp,
            ];

            // Simpan data ke database melalui model
            if ($this->m_konsumen->insert_konsumen($data)) {
                $this->session->set_flashdata('info', '<div class="alert alert-success">Registrasi berhasil! Silakan login.</div>');
                redirect('konsumen/login'); // Redirect ke halaman login setelah registrasi berhasil
            } else {
                $this->session->set_flashdata('info', '<div class="alert alert-danger">Registrasi gagal, coba lagi.</div>');
                redirect('konsumen/register');
            }
        }
    }
  
  
  

  // Halaman login konsumen
  public function login()
  {
      $this->load->view('frontend/login_konsumen');
  }

  // Proses autentikasi login
  public function auth_login()
  {
      // Ambil data dari form
      $email = $this->input->post('k_email');
      $password = $this->input->post('password');
    
      // Cek apakah email ada dalam database
      $konsumen = $this->m_konsumen->cek_email($email);
    
  
      if ($konsumen) {
          // Verifikasi password
          if (password_verify($password, $konsumen->password)) {
              // Jika password cocok, simpan data konsumen ke session
              $this->session->set_userdata('konsumen', $konsumen);
              redirect('home'); // Ganti dengan halaman yang sesuai setelah login
          } else {
              $this->session->set_flashdata('error', 'Password salah!');
              redirect('konsumen/login');
          }
      } else {
          $this->session->set_flashdata('error', 'Email tidak terdaftar!');
          redirect('konsumen/login');
      }
  }
  

  public function cek_email($email)
{
    return $this->db->get_where('konsumen', ['k_email' => $email])->row();
}

  

  // Logout
  public function logout()
  {
      $this->session->unset_userdata('konsumen');
      redirect('home');
  }
}