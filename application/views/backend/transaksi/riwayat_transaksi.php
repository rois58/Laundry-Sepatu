<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
</head>
<body>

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
    }, 5000); // 7000ms = 7 detik
  </script>
<?php } ?>

<div class="container-fluid">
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
                        <th>Tanggal Masuk</th>
                        <th>Kode Transaksi</th>
                        <th>Konsumen</th>
                        <th>Paket</th>
                        <th>Jumlah (pcs)</th>
                        <th>Grand Total</th>
                        <th>Tanggal Ambil</th>
                        <th>Status Bayar</th>
                        <th>Status</th>
                        <th>Opsi</th>
                    </tr>
                </thead>
                
              <tbody>
                <?php
                    $no = 1;
                    foreach ($data as $row){?>
                      <tr>
                        <td><?= $no++;?></td>
                        <td><?= $row->tgl_masuk;?></td>
                        <td><?= $row->kode_transaksi;?></td>
                        <td><?= $row->nama_konsumen;?></td>
                        <td><?= $row->nama_paket;?></td>
                        <td><?= $row->jumlah_sepatu;?></td>
                        <td><?= "Rp.  ".number_format( $row->grand_total,0,'.','.');?></td>
                        <td><?= $row->tgl_ambil;?></td>
                        <td><?= $row->bayar;?></td> 
                        <td>
                            <?php
                            if ($row->status == "Baru") {?>
                                <select name="status" class="badge badge-danger status">
                                  <option value="<?= $row->kode_transaksi?>Baru" selected>Baru</option>
                                  <option value="<?= $row->kode_transaksi?>Proses">Proses</option>
                                  <option value="<?= $row->kode_transaksi?>Selesai ">Selesai</option>
                                </select>
                            <?php }else if($row->status == "Proses"){?>
                              <select name="status" class="badge badge-warning status">
                                  <option value="<?= $row->kode_transaksi?>Baru">Baru</option>
                                  <option value="<?= $row->kode_transaksi?>Proses" selected>Proses</option>
                                  <option value="<?= $row->kode_transaksi?>Selesai">Selesai</option>
                                </select>
                            <?php }else{?>
                              <button class="btn btn-success btn-sm dropdown-toggle">Selesai</button>
                            <?php }
                          ?>
                        </td>
                        
                        <?php 
                          if ($row->status == "Selesai") {?>
                              <td>
                                  <a href="<?= base_url()?>transaksi/detail/<?= $row->kode_transaksi?>" class="btn btn-primary btn-sm">Detail</a>
                              </td>
                          <?php }else{?>
                            <td>
                              <a href="<?= base_url()?>transaksi/detail/<?= $row->kode_transaksi?>" class="btn btn-primary btn-sm">Detail</a>
                              <a href="<?= base_url()?>transaksi/edit_transaksi/<?= $row->kode_transaksi;?>" class="btn btn-warning btn-sm">Edit</a>
                            </td>
                          <?php }                 
                        ?>
                        
                      </tr>
                    <?php }
                ?>      
              </tbody>                
            </table>
          </div>
        </div>
      </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.js" 
      integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4=" 
        crossorigin="anonymous">
    </script>

    <script>
      $('.status').change(function(){
        var status = $(this).val();
        var kt = status.substr(0,13);
        var stt = status.substr(13,10);

        $.ajax({
          url : "<?= base_url()?>transaksi/update_status",
          method : "post",
          data : {kt:kt, stt:stt}
        });
        location.reload();
      });
    </script>
    
  </body>
</html>



