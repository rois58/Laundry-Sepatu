<?php
    date_default_timezone_set('Asia/Jakarta');
    $tgl_masuk = date('Y-m-d h:i:s');
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $judul; ?></title>
  <style>
    body {
        font-family: Arial, sans-serif;
        background-color: #f8f9fa;
        margin: 0;
        padding: 0;
    }

    .container-fluid {
        padding: 20px;
        max-width: 900px; /* Membatasi lebar tabel */
        margin: 0 auto; /* Pusatkan tampilan */
    }

    h1 {
        color: #4e73df;
        font-weight: bold;
        text-align: center; /* Memusatkan judul */
    }

    .card {
        background: #fff;
        border-radius: 8px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        overflow: hidden;
        margin-bottom: 20px;
    }

    .card-body {
        padding: 20px;
    }

    .form-group {
        margin-bottom: 15px;
    }

    label {
        display: block;
        font-weight: bold;
        margin-bottom: 5px;
    }

    .form-control {
        width: 100%;
        padding: 10px;
        border: 1px solid #ddd;
        border-radius: 4px;
    }

    .btn {
        padding: 8px 16px;
        border-radius: 4px;
        text-decoration: none;
        font-weight: bold;
        font-size: 14px;
        width: auto;
        border: none;
        color: #fff;
        cursor: pointer;
    }

    .btn-sm {
    padding: 6px 12px; /* Tombol kecil dengan padding lebih kecil */
    font-size: 13px;
    }

    .btn-primary {
        background-color: #4e73df;
    }

    .btn-primary:hover {
        background-color: #375a7f;
    }

    .btn-danger {
        background-color: #e74a3b;
    }

    .btn-danger:hover {
        background-color: #c73027;
    }

    .alert {
        padding: 10px 15px;
        margin-bottom: 15px;
        border-radius: 5px;
    }

    .alert-success {
        background-color: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
    }
  </style>
</head>
<body>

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
    }, 5000); // 5 detik
  </script>
<?php } ?>

<div class="container-fluid">
    <h1 class="h3 mb-2 text-gray-800"><?= $judul; ?></h1>
    <div class="card">
        <div class="card-body">
            <form method="post" action="<?= base_url() ?>transaksi/simpan">
                <div class="form-group">
                    <input type="text" name="kode_transaksi" value="<?= "TR".date('Ymd').$kode_transaksi ?>" class="form-control" readonly>
                </div>
                <div class="form-group">
                    <input type="text" name="nama_konsumen" value="<?= $this->session->userdata('konsumen')->nama_konsumen; ?>" class="form-control" readonly>
                    <input type="hidden" name="kode_konsumen" value="<?= $this->session->userdata('konsumen')->kode_konsumen; ?>" class="form-control">
                </div>
                <div class="form-group">
                    <select name="kode_paket" id="paket" class="form-control" required>
                        <option value="" selected> - Pilih Paket - </option>
                        <?php foreach ($paket as $row) { ?>
                            <option value="<?= $row->kode_paket; ?>"><?= $row->nama_paket; ?></option>
                        <?php } ?>
                    </select>
                </div>
                <div class="form-group">
                    <input type="text" id="harga" class="form-control" placeholder="Harga Paket" readonly>
                </div>
                <div class="form-group">
                    <input type="number" name="jumlah_sepatu" id="jumlah_sepatu" class="form-control" placeholder="Sepatu (pcs)">
                </div>
                <div class="form-group">
                    <input type="number" name="grand_total" id="grand_total" class="form-control" placeholder="Total" readonly>
                </div>
                <input type="hidden" name="tgl_masuk" value="<?= $tgl_masuk ?>">
                <input type="hidden" name="bayar" value="Belum Lunas">
                <input type="hidden" name="status" value="Baru">

                <div class="form-group">
                    <button type="submit" class="btn btn-primary btn-sm" style="width: auto;">Pesan</button>
                    <a href="<?= base_url() ?>home" class="btn btn-danger btn-sm" style="width: auto;">Batal</a>
                </div>

            </form>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script>
    $('#paket').change(function() {
        var kode_paket = $(this).val();
        $.ajax({
            url: '<?= base_url() ?>transaksi/getHargaPaket',
            method: 'POST',
            data: { kode_paket: kode_paket },
            dataType: 'JSON',
            success: function(hasil) {
                $('#harga').val(hasil.harga_paket);
            },
            error: function(xhr, status, error) {
                console.error(xhr.responseText);
            }
        });
    });

    $('#jumlah_sepatu').keyup(function() {
        var jumlah_sepatu = $(this).val();
        var harga = document.getElementById('harga').value;
        $('#grand_total').val(jumlah_sepatu * harga);
    });
</script>

</body>
</html>
