<div class="container-fluid">
  <?php if (!empty($this->session->flashdata('info'))) { ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert" id="notification">
      <strong>Selamat!</strong> <?= $this->session->flashdata('info') ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <script>
      setTimeout(function() {
        var notification = document.getElementById('notification');
        if (notification) {
          notification.classList.remove('show');
          notification.classList.add('fade');
        }
      }, 7000);
    </script>
  <?php } ?>

  <div class="row">
    <div class="col-md-12">
      <a href="<?= base_url()?>Paket/tambah" class="btn btn-primary">Tambah Paket</a> <br><br>
    </div>
  </div>

  <h1 class="h3 mb-2 text-gray-800"><?= $judul;?></h1>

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
              <th>Kode Paket</th>
              <th>Nama Paket</th>
              <th>Harga Paket</th>
              <th>Foto Paket</th>
              <th>Opsi</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $no = 1;
            foreach ($data as $row) { ?>
              <tr>
                <td><?= $no++; ?></td>
                <td><?= $row->kode_paket; ?></td>
                <td><?= $row->nama_paket; ?></td>
                <td><?= "Rp.".number_format($row->harga_paket); ?></td>
                <td><img src="<?= base_url('assets/img/paket/'.$row->f_paket); ?>" width="100"></td>
                <td>
                  <a href="<?= base_url()?>paket/edit/<?= $row->kode_paket?>" class="btn btn-warning btm-sm"> Edit </a>
                  <a href="<?= base_url()?>paket/delete/<?= $row->kode_paket?>" class="btn btn-danger btm-sm" onclick="return confirm('Yakin Mau Hapus?')"> Hapus </a>
                </td>
              </tr>
            <?php } ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
