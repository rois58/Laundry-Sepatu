<div class="container">
    <h3><?= $judul; ?></h3>

    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success"><?= $this->session->flashdata('success'); ?></div>
    <?php endif; ?>

    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger"><?= $this->session->flashdata('error'); ?></div>
    <?php endif; ?>

    <form method="POST" action="<?= base_url('profil/update'); ?>" enctype="multipart/form-data">
        <div class="form-group">
            <label>Username</label>
            <input type="text" name="username" class="form-control" value="<?= $profil['username']; ?>" required>
        </div>
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" class="form-control" value="<?= $profil['email']; ?>" readonly>
        </div>
        <div class="form-group">
            <label>Foto Profil</label>
            <?php if (!empty($profil['foto_profil'])): ?>
                <img src="<?= base_url('assets/img/foto_profil/' . $profil['foto_profil']); ?>" class="img-thumbnail" alt="Foto Profil" width="100">
            <?php else: ?>
                <img src="<?= base_url('assets/img/foto_profil/default.png'); ?>" class="img-thumbnail" alt="Foto Profil" width="100">
            <?php endif; ?>
            <input type="file" name="foto_profil" class="form-control">
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
</div>
