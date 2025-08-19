<div class="container mt-5">
    <div class="card shadow-lg">
        <div class="card-header bg-info text-white text-center">
            <h2>Profil Saya</h2>
        </div>
        <div class="card-body">
            <div class="row">
                <!-- Bagian Foto Profil -->
                <div class="col-md-4 text-center mb-3">
                    <?php if (!empty($profil->image)): ?>
                        <img src="<?= base_url('assets/img/foto_profil/' . $profil->image); ?>" 
                             alt="Foto Profil" 
                             class="img-thumbnail rounded-circle" 
                             style="width: 150px; height: 150px; object-fit: cover;">
                    <?php else: ?>
                        <div class="text-muted">Foto tidak tersedia</div>
                    <?php endif; ?>
                </div>
                <!-- Bagian Informasi Profil -->
                <div class="col-md-8">
                    <table class="table table-borderless">
                        <tbody>
                            <tr>
                                <th style="width: 35%;">Kode Konsumen</th>
                                <td><?= $profil->kode_konsumen; ?></td>
                            </tr>
                            <tr>
                                <th>Nama</th>
                                <td><?= $profil->nama_konsumen; ?></td>
                            </tr>
                            <tr>
                                <th>Email</th>
                                <td><?= $profil->k_email; ?></td>
                            </tr>
                            <tr>
                                <th>Alamat</th>
                                <td><?= $profil->alamat_konsumen; ?></td>
                            </tr>
                            <tr>
                                <th>Nomor Telepon</th>
                                <td><?= $profil->no_telp; ?></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
