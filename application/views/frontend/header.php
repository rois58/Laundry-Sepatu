<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@600&display=swap" rel="stylesheet">


    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
    <link rel="stylesheet" type="text/css" href="assets/css/style.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <title>Shoe's Laundry</title>
    <style>
      .navbar-nav .nav-item {
          margin-right: 5px; /* Tambahkan jarak antar menu */
      }
      .btn-primary {
          margin-left: auto; /* Posisi tombol cek status ke pojok kanan */
      }
      .img-profile {
          width: 40px; /* Ukuran gambar profil */
          height: 40px; /* Ukuran gambar profil */
          object-fit: cover; /* Menjaga rasio gambar agar tidak terdistorsi */
      }
    </style>
  </head>

  <body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-info fixed-top">
      <div class="container">
      <a style="font-size: 30px; font-family: 'Cinzel', serif;" class="page-scroll oleo-font navbar-brand" href="<?= base_url('home'); ?>">
  <img src="assets/img/img_properties/logo.jpg" height="50"> Shoe' Fresh
</a>

        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
          <div class="navbar-nav text-center">
            <a class="text-light nav-item nav-link page-scroll" href="<?= base_url('home'); ?>">Beranda</a>
            <!-- <a class="text-light nav-item nav-link page-scroll" href="#LayananKami">Layanan</a>
            <a class="text-light nav-item nav-link page-scroll" href="#testimoni">Testimoni</a>
            <a class="text-light nav-item nav-link page-scroll" href="#kontak">Kontak</a> -->
            <a class="text-light nav-item nav-link page-scroll" href="<?= base_url('pemesanan'); ?>">Pemesanan</a>
          </div>
          <div class="navbar-nav ml-auto">
            <?php
            $profil = $this->session->userdata('konsumen'); // Ambil data dari session
            if ($profil): ?>
              <!-- Menu Cek Status Pesanan -->
              <a class="nav-item nav-link px-3 py-2 btn btn-primary rounded-pill text-white" href="<?= base_url('cek_laundry'); ?>">
                <i class="fas fa-fw fa-check"></i> Cek Status Pesanan
              </a>
              <a class="nav-link dropdown-toggle" href="#" id="dropdownMenuLink" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <!-- Debug data profil -->
                <span class="mr-2 d-none d-lg-inline text-gray-600 small"><?= htmlspecialchars($profil->nama_konsumen); ?></span>
                <img class="img-profile rounded-circle" 
     src="<?= !empty($profil->image) ? base_url('assets/img/foto_profil/' . $profil->image . '?v=' . time()) : base_url('assets/img/undraw_profile.svg'); ?>" 
     alt="Foto Profil">

              </a>

              <!-- Dropdown - User Information -->
              <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="dropdownMenuLink">
                  <a class="dropdown-item" href="<?= base_url('k_profil'); ?>">
                      <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>
                      Lihat Profil
                  </a>
                  <a class="dropdown-item" href="<?= base_url('e_profil'); ?>">
                      <i class="fas fa-edit fa-sm fa-fw mr-2 text-gray-400"></i>
                      Edit Profil
                  </a>
                  <a class="dropdown-item" href="<?= base_url('konsumen/logout'); ?>">
                      <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                      Logout
                  </a>
              </div>
            <?php else: ?>
              <!-- Jika konsumen belum login -->
              <a class="nav-item nav-link" href="<?= base_url('konsumen/login'); ?>">Login</a>
              <a class="nav-item nav-link" href="<?= base_url('konsumen/register'); ?>">Register</a>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </nav>
    <!-- Akhir Navbar -->
    
    <!-- Section Hero -->
    <section id="tentang" class="hero-section">
      <div class="container">
        <h1>Jaga sepatu kesayanganmu tetap awet dan terlihat baru dengan Shoe' Fresh!</h1>
        <p>Kami juga menyediakan tips perawatan harian yang mudah agar sepatu selalu tampil maksimal. Rawat sepatu dengan penuh cinta dan biarkan mereka menemani setiap langkahmu dengan percaya diri.</p>
        <a href="<?= base_url('pemesanan'); ?>" class="btn btn-custom" >Gunakan Layanan Sekarang</a>
      </div>
    </section>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js" integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-Fy6S3B9q64WdZWQUiU+q4/2Lc9npb8tCaSX9FK7E8HnRr0Jz8D6OP9dO5Vg3Q9ct" crossorigin="anonymous"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script type="text/javascript">
      AOS.init({ easing: 'ease-in-out-sine' });
    </script>
  </body>
</html>
