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
        }

        h1 {
            color: #17a2b8;
            font-weight: bold;
        }

        .card {
            background-color: #ffffff;
            border: 1px solid #ddd;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .card-body {
            padding: 20px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        label {
            font-weight: bold;
            color: #495057;
        }

        .form-control {
            border: 1px solid #ced4da;
            border-radius: 5px;
            padding: 10px;
            width: 100%;
            box-sizing: border-box;
        }

        .form-control:focus {
            border-color: #17a2b8;
            outline: none;
            box-shadow: 0 0 5px rgba(23, 162, 184, 0.5);
        }

        .btn {
            padding: 10px 15px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
        }

        .btn-primary {
            background-color: #17a2b8;
            color: #fff;
            border: none;
        }

        .btn-primary:hover {
            background-color: #138f9a;
        }

        .btn-danger {
            background-color: #dc3545;
            color: #fff;
            border: none;
        }

        .btn-danger:hover {
            background-color: #c82333;
        }

        .alert {
            padding: 10px 15px;
            border-radius: 5px;
            margin-bottom: 15px;
            font-weight: bold;
        }

        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
    </style> 
</head>
<body>
    <div class="container-fluid">
        <h1><?= $judul; ?></h1>
        <div class="card">
            <div class="card-body">
                <?php if ($this->session->flashdata('error')): ?>
                    <div class="alert alert-danger"><?= $this->session->flashdata('error'); ?></div>
                <?php endif; ?>
                <?php if ($this->session->flashdata('success')): ?>
                    <div class="alert alert-success"><?= $this->session->flashdata('success'); ?></div>
                <?php endif; ?>
                <form method="post" action="<?= base_url('pemesanan/simpan'); ?>">
                    <div class="form-group">
                        <label for="kode_konsumen">Kode Konsumen</label>
                        <input type="text" id="kode_konsumen" name="kode_konsumen" value="<?= $kode_konsumen; ?>" class="form-control" readonly>
                    </div>
                    <div class="form-group">
                        <label for="nama_konsumen">Nama Konsumen</label>
                        <input type="text" id="nama_konsumen" name="nama_konsumen" value="<?= isset($nama_konsumen) ? htmlspecialchars($nama_konsumen) : ''; ?>" class="form-control" placeholder="Input Nama Konsumen" readonly>
                    </div>

                    <div class="form-group">
                        <label for="alamat_konsumen">Alamat Konsumen</label>
                        <textarea id="alamat_konsumen" name="alamat_konsumen" class="form-control" cols="30" rows="5" placeholder="Input Alamat" required></textarea>
                    </div>
                    <div class="form-group">
                        <label for="no_telp">No. Telepon</label>
                        <input type="text" id="no_telp" name="no_telp" class="form-control" placeholder="Input No. Telepon" required>
                    </div>
                    <div class="form-group">
                        <button type="submit" class="btn btn-primary btn-sm" style="width: auto;">Simpan</button>
                    <a href="<?= base_url('home'); ?>" class="btn btn-danger btn-sm" style="width: auto;">Batal</a>
</div>

            </div>
        </div>
    </div>
</body>
</html>
