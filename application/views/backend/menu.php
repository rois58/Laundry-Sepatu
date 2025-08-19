<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
  <style>
  .bg_menu {
    background-image: linear-gradient(#17a2b8, #17a2b8);
  }
</style>


</head>
<body>
  <!-- Sidebar -->
<ul class="navbar-nav bg_menu bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

<!-- Sidebar - Brand -->
<a class="sidebar-brand d-flex align-items-center justify-content-center" href="<?= base_url()?>dashboard">
    <div class="sidebar-brand-icon rotate-n-15">
        <i class="fas fa-laugh-wink"></i>
    </div>
    <div class="sidebar-brand-text mx-3">SHOE'LAUNDRY</div>
</a>

<!-- Divider -->
<hr class="sidebar-divider my-0">

<!-- Nav Item - Dashboard -->
<li class="nav-item active">
    <a class="nav-link" href="<?= base_url()?>dashboard">
        <i class="fas fa-fw fa-tachometer-alt"></i>
        <span>Dashboard</span></a>
</li>

<!-- Nav Item - Charts -->

<li class="nav-item">
    <a class="nav-link" href="<?= base_url()?>konsumen">
        <i class="fas fa-fw fa-users"></i>
        <span>Data Konsumen</span></a>
</li>

<!-- Nav Item - Tables -->
<li class="nav-item">
    <a class="nav-link" href="<?= base_url()?>paket">
        <i class="fas fa-fw fa-box"></i>
        <span>Data Pakat</span></a>
</li>


<li class="nav-item">
    <a class="nav-link" href="<?= base_url()?>transaksi/riwayat">
        <i class="fas fa-fw fa-credit-card"></i>
        <span>Riwayat Transaksi</span></a>
</li>


<li class="nav-item">
    <a class="nav-link" href="<?= base_url()?>laporan">
        <i class="fas fa-fw fa-file-alt"></i>
        <span>Laporan</span></a>
</li>

</ul>
</body>
</html>