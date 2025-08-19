<html>
  <head>
    <title>Laporan Transaksi</title>
    <style>
      body {
        font-family: sans-serif;
        margin: 0;
        padding: 0;
        background-color: #f4f4f9;
      }
      .container {
        width: 80%;
        margin: auto;
        padding: 20px;
        background: #ffffff;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        border-radius: 8px;
      }
      h1 {
        text-align: center;
        font-size: 28px;
        font-weight: bold;
        color: #333;
        margin-bottom: 10px;
      }
      h2 {
        text-align: center;
        font-size: 18px;
        color: #555;
        margin-bottom: 30px;
      }
      table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 20px;
      }
      th, td {
        padding: 12px;
        text-align: left;
        border: 1px solid #ddd;
      }
      th {
        background-color: #4CAF50;
        color: white;
        font-size: 14px;
      }
      td {
        font-size: 13px;
        color: #333;
      }
      tr:nth-child(even) {
        background-color: #f9f9f9;
      }
      tr:hover {
        background-color: #f1f1f1;
      }
      .footer {
        text-align: center;
        margin-top: 20px;
        font-size: 12px;
        color: #888;
      }
    </style>
  </head>

  <body>
    <div class="container">
      <h1>Laporan Transaksi</h1>
      <h2>Dari Tanggal <?= mediumdate_indo($this->session->userdata('tanggal_mulai'));?> Sampai Tanggal <?= mediumdate_indo($this->session->userdata('tanggal_akhir'));?></h2>

      <table>
        <tr>
          <th>Tanggal Masuk</th>
          <th>Kode Transaksi</th>
          <th>Konsumen</th>
          <th>Paket</th>
          <th>Jumlah (pcs)</th>
          <th>Grand Total</th>
          <th>Status</th>
        </tr>

        <?php foreach ($laporan as $row) { ?>
          <tr>
            <td><?= mediumdate_indo($row->tgl_masuk);?></td>
            <td><?= $row->kode_transaksi;?></td>
            <td><?= $row->nama_konsumen;?></td>
            <td><?= $row->nama_paket;?></td>
            <td><?= $row->jumlah_sepatu;?></td>
            <td><?= $row->grand_total;?></td>
            <td><?= $row->status;?></td>
          </tr>
        <?php } ?>
      </table>

      <div class="footer">
        Laporan ini dibuat secara otomatis oleh sistem pada <?= date('d-m-Y H:i:s'); ?>
      </div>
    </div>
  </body>
</html>
