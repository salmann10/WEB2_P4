<?php
include "koneksi.php";
?>

<div class="card mb-4">
    <div class="card-header bg-primary text-white">
        <i class="fas fa-history me-1"></i> Riwayat Aktivitas Pengguna
    </div>
    <div class="card-body">
        <?php
        $query = mysqli_query($koneksi, "
            SELECT l.*, u.username 
            FROM tb_activity_log l
            LEFT JOIN tb_user u ON l.user_id = u.id_user
            ORDER BY l.waktu DESC
        ");

        if (!$query) {
            echo "<p class='text-danger'>Terjadi kesalahan query: " . mysqli_error($koneksi) . "</p>";
        } elseif (mysqli_num_rows($query) == 0) {
            echo "<p class='text-muted'>Belum ada aktivitas pengguna.</p>";
        } else {
            while ($data = mysqli_fetch_array($query)) {
        ?>
                <div class="activity-item border-start border-3 border-primary ps-3 mb-3">
                    <p class="mb-1">
                        <strong><?= htmlspecialchars($data['username']); ?></strong> 
                        <span class="text-muted">melakukan</span> 
                        <?= htmlspecialchars($data['aktivitas']); ?>
                    </p>
                    <small class="text-secondary"><?= date('d M Y H:i:s', strtotime($data['waktu'])); ?></small>
                </div>
        <?php
            }
        }
        ?>
    </div>
</div>

<style>
.activity-item {
    background: #ffffff;
    border-radius: 8px;
    padding: 10px 15px;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
}
.activity-item:hover {
    background-color: #f8f9fa;
    transition: background-color 0.2s ease;
}
</style>
