<div class="container-fluid">

<?php
if (!empty($this->session->flashdata('info'))) { ?>
  <div class="alert alert-success alert-dismissible fade show" role="alert" id="notification">
    <strong>Selamat!</strong> <?= $this->session->flashdata('info') ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>

  <script>
    // Menunggu 7 detik sebelum menghapus notifikasi
    setTimeout(function() {
      var notification = document.getElementById('notification');
      if (notification) {
        notification.classList.remove('show');
        notification.classList.add('fade');
      }
    }, 7000); // 7000ms = 7 detik
  </script>
<?php } ?>

<!--
<div class="row">
  <div class="col-md-12">
    <a href="<?= base_url()?>konsumen/tambah" class="btn btn-primary">Tambah Konsumen</a> <br><br>
  </div>
</div>

<!-- Page Heading -->
<h1 class="h3 mb-2 text-gray-800"><?= $judul;?></h1>

<!-- DataTales Example -->
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary"><?= $judul;?></h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Kode Konsumen</th>
                        <th>Nama Konsumen</th>
                        <th>Email Konsumen</th>
                        <th>Alamat</th>
                        <th>No. Telepon</th>
                        <th>opsi</th>
                    </tr>
                </thead>
                
                <tbody>
  <?php
  $no = 1;
  foreach ($data as $row) { ?>
    <tr>
      <td><?= $no++; ?></td>
      <td><?= $row->kode_konsumen; ?></td>
      <td><?= $row->nama_konsumen; ?></td>
      <td><?= $row->k_email; ?></td>
      <td><?= $row->alamat_konsumen; ?></td>
      <td><?= $row->no_telp; ?></td>
      <td>
       <!-- <a href="<?= base_url()?>konsumen/edit/<?= $row->kode_konsumen?>" class="btn btn-warning btm-sm"> Edit </a> -->
       <a href="<?= base_url()?>konsumen/delete/<?= $row->kode_konsumen?>" class="btn btn-danger btm-sm" onclick="return confirm('Yakin Mau Hapus?')"> Hapus </a>
      </td>
    </tr>
  <?php } ?>
</tbody>

                
</table>
</div>
</div>
</div>
</div>
