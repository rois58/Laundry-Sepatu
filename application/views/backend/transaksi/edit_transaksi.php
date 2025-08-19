<?php
    date_default_timezone_set('Asia/Jakarta');
    $tgl_masuk = date('Y-m-d h:i:s');
?>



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
    <div class="card shadwon mb-4">
    <div class="card-body">
    <form method="post" action="<?= base_url()?>transaksi/update">
    <div class="form-group">
        <input type="text" name="kode_transaksi" value="<?= $transaksi['kode_transaksi']?>" class="form-control" readonly>
    </div>
    <div class="form-group">
      <select name="kode_konsumen" class="form-control" required>
        <?php foreach ($konsumen as $kons) { 
          if ($transaksi['kode_konsumen'] == $kons->kode_konsumen) {?>
            <option value="<?= $kons->kode_konsumen?>" selected> <?= $kons->nama_konsumen?></option>
          <?php }else{?>
            <option value="<?= $kons->kode_konsumen?>"> <?= $kons->nama_konsumen?></option>
          <?php }
         } 
        ?>
      </select>      
    </div>

    <div class="form-group">
      <select name="kode_paket" id="paket" class="form-control" required>
      <?php foreach ($paket as $pkt) { 
          if ($transaksi['kode_paket'] == $pkt->kode_paket) {?>
            <option value="<?= $pkt->kode_paket?>" selected> <?= $pkt->nama_paket?></option>
          <?php }else{?>
            <option value="<?= $pkt->kode_paket?>"> <?= $pkt->nama_paket?></option>
          <?php }
         } 
        ?>
      </select>      
    </div>

    <div class="form-group">
      <input type="text" id="harga"  class="form-control" value="<?= $transaksi['harga_paket'];?>" placeholder="Harga Paket" readonly>  
    </div>
    
    <div class="form-group">
      <input type="number" name="jumlah_sepatu" id="jumlah_sepatu" class="form-control" value="<?= $transaksi['jumlah_sepatu'];?>" placeholder="Sepatu (pcs)">  
    </div>

    <div class="form-group">
        <input type="number" name="grand_total" id="grand_total" class="form-control" value="<?= $transaksi['grand_total'];?>" placeholder="Total" readonly>
    </div>
    
    <div class="form-group" hidden>
        <input type="text" name="tgl_masuk" value="<?= $tgl_masuk?>" id="grand_total" class="form-control" placeholder="Tanggal Masuk" readonly>
    </div>

    <div class="form-group">
      <select name="bayar" class="form-control">
        <?php
          if ($transaksi['bayar'] == "Lunas") {?>
              <option value="Lunas" selected> Lunas </option>
              <option value="Belum Lunas"> Belum Lunas </option>
          <?php }else{?>
              <option value="Lunas"> Lunas </option>
              <option value="Belum Lunas" selected> Belum Lunas </option>
          <?php }
        ?>

      </select>
    </div>

    <div class="form-group" hidden>
        <input type="text" name="status" value="Baru" id="grand_total" class="form-control" placeholder="Status" readonly>
    </div>

    <div class="form-group">
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="<?= base_url()?>transaksi/riwayat" class="btn btn-danger">Batal</a>
    </div>
</form>

    </div>
    </div>
  </div>
  <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
</body>
</html>

<script>
  $('#paket').change(function() {
    var kode_paket = $(this).val();

    $.ajax({
        url: '<?= base_url()?>transaksi/getHargaPaket',
        method: 'POST',
        data: { kode_paket: kode_paket },
        dataType: 'JSON',
        success: function(hasil) {
            $('#harga').val(hasil.harga_paket);
        },
        error: function(xhr, status, error) {
            console.error(xhr.responseText); // Debugging jika terjadi error
        }
    });
});

    $('#jumlah_sepatu').keyup(function(){
      var jumlah_sepatu = $(this).val();
      var harga = document.getElementById('harga').value;
      $('#grand_total').val(jumlah_sepatu * harga);
    });

</script>