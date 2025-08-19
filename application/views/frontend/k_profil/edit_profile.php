<div class="container mt-5">
    <div class="card shadow-lg">
        <div class="card-header bg-info text-white text-center">
            <h2>Edit Profil</h2>
        </div>
        <div class="card-body">
            <form action="<?= base_url('e_profil/update_profil'); ?>" method="post" enctype="multipart/form-data">
                <!-- Nama -->
                <div class="form-group mb-3">
                    <label for="nama_konsumen" class="form-label">Nama</label>
                    <input type="text" id="nama_konsumen" name="nama_konsumen" class="form-control" value="<?= $profil->nama_konsumen; ?>" required>
                </div>

                <!-- Email -->
                <div class="form-group mb-3">
                    <label for="k_email" class="form-label">Email</label>
                    <input type="email" id="k_email" name="k_email" class="form-control" value="<?= $profil->k_email; ?>" readonly>
                </div>

                <!-- Alamat -->
                <div class="form-group mb-3">
                    <label for="alamat_konsumen" class="form-label">Alamat</label>
                    <textarea id="alamat_konsumen" name="alamat_konsumen" class="form-control" rows="3" required><?= $profil->alamat_konsumen; ?></textarea>
                </div>

                <!-- Nomor Telepon -->
                <div class="form-group mb-3">
                    <label for="no_telp" class="form-label">Nomor Telepon</label>
                    <input type="text" id="no_telp" name="no_telp" class="form-control" value="<?= $profil->no_telp; ?>" required>
                </div>

                <!-- Foto Profil -->
                <div class="form-group mb-3">
                    <label for="image" class="form-label">Foto Profil</label>
                    <div class="mb-2">
                        <?php if (!empty($profil->image)): ?>
                            <img src="<?= base_url('assets/img/foto_profil/' . $profil->image); ?>" 
                                 class="img-thumbnail" alt="Foto Profil" 
                                 style="width: 120px; height: 120px; object-fit: cover;">
                            <input type="hidden" name="old_image" value="<?= $profil->image; ?>">
                        <?php else: ?>
                            <img src="<?= base_url('assets/img/foto_profil/default.png'); ?>" 
                                 class="img-thumbnail" alt="Foto Profil" 
                                 style="width: 120px; height: 120px; object-fit: cover;">
                        <?php endif; ?>
                    </div>
                    <input type="file" id="image" name="image" class="form-control">
                </div>

                <!-- Tombol Simpan -->
                <div class="text-center mt-4">
                    <button type="submit" class="btn btn-primary px-4">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
