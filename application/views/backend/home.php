<!-- Begin Page Content -->
<div class="container-fluid">

<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Dashboard</h1>

</div>

<!-- Content Row -->
<div class="row">

    <!-- Earnings (Monthly) Card Example -->
    <div class="col-xl-4 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                            Total Konsumen</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $total_konsumen?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-users fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Earnings (Monthly) Card Example -->
    <div class="col-xl-4 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                            Transaksi Baru</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $transaksi_baru?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-dollar-sign fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Earnings (Monthly) Card Example -->
    <div class="col-xl-4 col-md-6 mb-4">
        <div class="card border-left-info shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Total Transaksi
                        </div>
                        <div class="row no-gutters align-items-center">
                            <div class="col-auto">
                                <div class="h5 mb-0 mr-3 font-weight-bold text-gray-800"><?= $total_transaksi?></div>
                            </div>
                            <div class="col">
                                <div class="progress progress-sm mr-2">
                                    <div class="progress-bar bg-info" role="progressbar"
                                        style="width: 50%" aria-valuenow="50" aria-valuemin="0"
                                        aria-valuemax="100"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-clipboard-list fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Dashboard -->
<div class="container-fluid">
    <div class="row">
        <!-- Total Konsumen -->
        <div class="col-xl-4 col-md-6 mb-4">
            <canvas id="totalKonsumenChart"></canvas>
        </div>

        <!-- Transaksi Baru -->
        <div class="col-xl-4 col-md-6 mb-4">
            <canvas id="transaksiBaruChart"></canvas>
        </div>

        <!-- Total Transaksi -->
        <div class="col-xl-4 col-md-6 mb-4">
            <canvas id="totalTransaksiChart"></canvas>
        </div>
    </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Diagram untuk Total Konsumen (Pie Chart)
    var ctx1 = document.getElementById('totalKonsumenChart').getContext('2d');
    var totalKonsumenChart = new Chart(ctx1, {
        type: 'pie', // Tipe diagram
        data: {
            labels: ['Total Konsumen'], // Label data
            datasets: [{
                data: [<?= $total_konsumen ?>],
                backgroundColor: ['rgba(54, 162, 235, 0.7)'],
                borderColor: ['rgba(54, 162, 235, 1)'],
                borderWidth: 1
            }]
        }
    });

    // Diagram untuk Transaksi Baru (Bar Chart)
    var ctx2 = document.getElementById('transaksiBaruChart').getContext('2d');
    var transaksiBaruChart = new Chart(ctx2, {
        type: 'bar', // Tipe diagram
        data: {
            labels: ['Transaksi Baru'],
            datasets: [{
                label: 'Transaksi Baru',
                data: [<?= $transaksi_baru ?>],
                backgroundColor: 'rgba(75, 192, 192, 0.7)',
                borderColor: 'rgba(75, 192, 192, 1)',
                borderWidth: 1
            }]
        },
        options: {
            scales: {
                y: { beginAtZero: true }
            }
        }
    });

    // Diagram untuk Total Transaksi (Line Chart)
    var ctx3 = document.getElementById('totalTransaksiChart').getContext('2d');
    var totalTransaksiChart = new Chart(ctx3, {
        type: 'line', // Tipe diagram
        data: {
            labels: ['Total Transaksi'], // Label x-axis
            datasets: [{
                label: 'Total Transaksi',
                data: [<?= $total_transaksi ?>],
                backgroundColor: 'rgba(255, 206, 86, 0.7)',
                borderColor: 'rgba(255, 206, 86, 1)',
                borderWidth: 2,
                fill: true // Area di bawah garis terisi warna
            }]
        },
        options: {
            scales: {
                y: { beginAtZero: true }
            }
        }
    });
</script>
