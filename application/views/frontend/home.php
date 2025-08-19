
<section>
  <div id="LayananKami" class="container">
    <div class="row" data-aos="fade-up" data-aos-duration="1000">
      <div class="col-12 mb-5 text-center">
        <h2>Layanan Kami</h2>
      </div>
    </div>
    <div class="row text-center" data-aos="fade-up" data-aos-duration="1000">
      <?php foreach ($paket as $p) { ?>
        <div class="col-md-3 mb-4">
          <div class="service-card">
            <div class="circle-icon">
              <!-- Menggunakan data dari database -->
              <img src="<?= base_url('assets/img/paket/' . $p->f_paket); ?>" class="img-fluid">
            </div>
            <h5><?= $p->nama_paket; ?></h5>
            <button class="btn btn-primary">MULAI Rp <?= number_format($p->harga_paket); ?></button>
          </div>
        </div>
      <?php } ?>
    </div>
  </div>
</section>




<section id="testimoni" class="testimoni bg-info mt-n5 p-5">
	<div class="container">
		<div class="row" data-aos="fade-up" data-aos-duration="1000">
			<div class="col-lg my-4 mb-5 text-white text-center">
				<h2>Testimoni</h2>
			</div>
		</div>
		<div class="row" data-aos="fade-up" data-aos-duration="1000">
			<div class="col-lg-6">
				<div class="card mb-3">
					<div class="row no-gutters">
						<div class="col-md-4">
							<img src="<?= base_url(); ?>assets/img/img_properties/gambar1.png" class="card-img" alt="img testimoni">
						</div>
						<div class="col-md-8">
							<div class="card-body">
								<h5 class="card-title">Cepat & Bersih</h5>
								<p class="card-text">Waktu pencucian hanya 1 hari untuk pakaian 10 kg. Meskipun cepat, tetapi tetap bersih.</p>
								<p class="card-text"><small class="text-muted">Influencer</small></p>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<div class="row" data-aos="fade-up" data-aos-duration="1000">
			<div class="col-lg-6 offset-lg-6">
				<div class="card mb-3">
					<div class="row no-gutters">
						<div class="col-md-4">
							<img src="<?= base_url(); ?>assets/img/img_properties/gambar2.png" class="card-img" alt="img testimoni">
						</div>
						<div class="col-md-8">
							<div class="card-body">
								<h5 class="card-title">Tepat waktu</h5>
								<p class="card-text">Tanggal selesai dicuci sangat cepat dan konsisten dengan aplikasi.</p>
								<p class="card-text"><small class="text-muted">Designer</small></p>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>



		<div class="row" data-aos="fade-up" data-aos-duration="1000">
			<div class="col-lg-6">
				<div class="card mb-3">
					<div class="row no-gutters">
						<div class="col-md-4">
							<img src="<?= base_url(); ?>assets/img/img_properties/gambar3.png" class="card-img" alt="img testimoni">
						</div>
						<div class="col-md-8">
							<div class="card-body">
								<h5 class="card-title">Pelayanan yang handal</h5>
								<p class="card-text">Pakaian yang berbahan katun tidak rusak meskipun di cuci di Laundry</p>
								<p class="card-text"><small class="text-muted">Model</small></p>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>


