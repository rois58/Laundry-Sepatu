<div class="container mt-5">
  <div class="card shadow-lg border-0">
    <div class="card-header bg-primary text-white text-center">
      <h3>Status Laundry</h3>
    </div>
    <div class="card-body">
      <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
          <thead class="bg-light">
            <tr class="text-center">
              <th>Nama Konsumen</th>
              <th>Tanggal Masuk</th>
              <th>Paket</th>
              <th>Total</th>
              <th>Status</th>
              <th>Progress</th>
            </tr>
          </thead>
          <tbody>
            <?php if (!empty($data)) { ?>
              <?php foreach ($data as $row) { ?>
                <tr>
                  <td><?= $row->nama_konsumen; ?></td>
                  <td class="text-center"><?= $row->tgl_masuk; ?></td>
                  <td class="text-center"><?= $row->nama_paket; ?></td>
                  <td class="text-end"><?= "Rp." . number_format($row->grand_total, 0, '.', '.'); ?></td>
                  <td class="text-center">
                    <?php if ($row->status === 'Selesai') { ?>
                      <span class="badge bg-success">Selesai</span>
                    <?php } elseif ($row->status === 'Proses') { ?>
                      <span class="badge bg-warning text-dark">Proses</span>
                    <?php } else { ?>
                      <span class="badge bg-danger">Baru</span>
                    <?php } ?>
                  </td>
                  <td>
                    <div class="progress" style="height: 20px;">
                      <?php if ($row->status === 'Baru') { ?>
                        <div class="progress-bar bg-danger" role="progressbar" style="width: 33%;" aria-valuenow="33" aria-valuemin="0" aria-valuemax="100">Baru</div>
                      <?php } elseif ($row->status === 'Proses') { ?>
                        <div class="progress-bar bg-warning text-dark" role="progressbar" style="width: 66%;" aria-valuenow="66" aria-valuemin="0" aria-valuemax="100">Proses</div>
                      <?php } else { ?>
                        <div class="progress-bar bg-success" role="progressbar" style="width: 100%;" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100">Selesai</div>
                      <?php } ?>
                    </div>
                  </td>
                </tr>
              <?php } ?>
            <?php } else { ?>
              <tr>
                <td colspan="6" class="bg-danger text-white text-center">Tidak ada data</td>
              </tr>
            <?php } ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<style>
  .table-hover tbody tr:hover {
    background-color: #f8f9fa;
  }
  .badge {
    font-size: 0.9rem;
    padding: 0.5em 0.75em;
  }
  .progress-bar {
    font-size: 0.8rem;
    font-weight: bold;
  }
</style>
