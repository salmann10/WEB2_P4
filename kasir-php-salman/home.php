<?php
include "koneksi.php";
date_default_timezone_set("Asia/Jakarta");
?>

<div class="container-fluid px-4">
    <!-- Greeting & Time -->
    <div class="d-flex justify-content-between align-items-center mt-4 mb-3">
        <div>
            <?php
            $jam = date('H');
            if ($jam < 12) {
                $salam = "Selamat Pagi";
            } elseif ($jam < 18) {
                $salam = "Selamat Siang";
            } elseif ($jam < 20) {
                $salam = "Selamat Sore";
            } else {
                $salam = "Selamat Malam";
            }
            ?>
            <h2><?= $salam; ?>, <span class="text-primary"><?= $_SESSION['tb_user']['nama']; ?></span>!</h2>
            <p class="text-muted mb-0">Semoga harimu menyenangkan dan produktif der!</p>
        </div>
        <div class="text-end">
            <h4 id="liveClock" class="text-secondary"></h4>
            <p class="text-muted mb-0"><?= date('l, d F Y'); ?></p>
        </div>
    </div>

    

    <!-- Statistik Cards -->
    <div class="row">
        <div class="col-xl-3 col-md-6">
            <div class="card bg-primary text-white mb-4 card-hover">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h2 class="mb-0"><?= mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM tb_pelanggan")); ?></h2>
                        <small>Total Pelanggan</small>
                    </div>
                    <i class="fas fa-users fa-2x opacity-75"></i>
                </div>
                <div class="card-footer text-center">
                    <a class="small text-white stretched-link" href="?page=pelanggan">View Details</a>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card bg-warning text-white mb-4 card-hover">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h2 class="mb-0"><?= mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM tb_produk")); ?></h2>
                        <small>Total Produk</small>
                    </div>
                    <i class="fas fa-box fa-2x opacity-75"></i>
                </div>
                <div class="card-footer text-center">
                    <a class="small text-white stretched-link" href="?page=produk">View Details</a>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card bg-success text-white mb-4 card-hover">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h2 class="mb-0"><?= mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM tb_penjualan")); ?></h2>
                        <small>Total Penjualan</small>
                    </div>
                    <i class="fas fa-shopping-cart fa-2x opacity-75"></i>
                </div>
                <div class="card-footer text-center">
                    <a class="small text-white stretched-link" href="?page=penjualan">View Details</a>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card bg-danger text-white mb-4 card-hover">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h2 class="mb-0"><?= mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM tb_user")); ?></h2>
                        <small>Total User</small>
                    </div>
                    <i class="fas fa-user-shield fa-2x opacity-75"></i>
                </div>
                <div class="card-footer text-center">
                    <a class="small text-white stretched-link" href="?page=user">View Details</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Chart Section -->
    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-chart-bar me-1"></i> Statistik Data Sistem
        </div>
        <div class="card-body">
            <canvas id="chartDashboard" height="100"></canvas>
        </div>
    </div>
</div>
<!-- Shortcut Buttons -->
<div class="mb-4">
        <a href="?page=activity_log" class="btn btn-outline-secondary"><i class="fas fa-history me-1"></i> Log Aktivitas</a>
    </div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('chartDashboard').getContext('2d');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['Pelanggan', 'Produk', 'Penjualan', 'User'],
        datasets: [{
            label: 'Total Data',
            data: [
                <?= mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM tb_pelanggan")); ?>,
                <?= mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM tb_produk")); ?>,
                <?= mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM tb_penjualan")); ?>,
                <?= mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM tb_user")); ?>
            ],
            backgroundColor: ['#0d6efd', '#ffc107', '#198754', '#dc3545']
        }]
    },
    options: {
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true } }
    }
});

// Live Clock
function updateClock() {
    const now = new Date();
    const jam = now.getHours().toString().padStart(2, '0');
    const menit = now.getMinutes().toString().padStart(2, '0');
    const detik = now.getSeconds().toString().padStart(2, '0');
    document.getElementById("liveClock").textContent = `${jam}:${menit}:${detik}`;
}
setInterval(updateClock, 1000);
updateClock();
</script>

<!-- Hover Style -->
<style>
.card-hover {
    transition: transform 0.25s ease, box-shadow 0.25s ease;
}
.card-hover:hover {
    transform: translateY(-6px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.2);
}
.btn-outline-primary, .btn-outline-warning, .btn-outline-success, .btn-outline-danger, .btn-outline-secondary {
    transition: all 0.2s ease-in-out;
}
.btn-outline-primary:hover, 
.btn-outline-warning:hover, 
.btn-outline-success:hover, 
.btn-outline-danger:hover,
.btn-outline-secondary:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 10px rgba(0,0,0,0.15);
}
</style>
