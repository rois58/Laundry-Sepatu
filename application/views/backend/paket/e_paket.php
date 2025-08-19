<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
</head>
<body>
  <div class="container-fluid">
    <h1 class="h3 mb-2 text-gray-800"><?= $judul;?></h1>
    <div class="card shadwon mb-4">
    <div class="card-body"> 
    <form method="post" action="<?= base_url() ?>paket/update" enctype="multipart/form-data">
    <div class="form-group">
        <input type="text" name="kode_paket" value="<?= $data['kode_paket']?>" class="form-control" readonly>
    </div>
    <div class="form-group">
        <input type="text" name="nama_paket" value="<?= $data['nama_paket']?>" class="form-control" placeholder="Input Nama Paket" required>
    </div>
    <div class="form-group">
        <input type="number" name="harga_paket" value="<?= $data['harga_paket']?>" class="form-control" placeholder="Input Harga Paket" required>
    </div>
    <div class="form-group">
        <label for="f_paket">Foto Paket</label>
        <input type="file" name="f_paket" class="form-control">
        <?php if ($data['f_paket']): ?>
            <p>Foto saat ini: <img src="<?= base_url('assets/img/paket/' . $data['f_paket']) ?>" alt="Foto Paket" width="100"></p>
        <?php endif; ?>
    </div>
    <input type="hidden" name="old_f_paket" value="<?= $data['f_paket'] ?>">  <!-- Menyimpan foto lama -->
    <div class="form-group">
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="<?= base_url()?>paket" class="btn btn-danger">Batal</a>
    </div>
</form>


    </div>
    </div>
  </div>
</body>
</html>