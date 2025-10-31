<?php
$id = $_GET['id'];

// Ambil data penjualan dan pelanggan
$query = mysqli_query($koneksi, "
    SELECT * FROM tb_penjualan 
    LEFT JOIN tb_pelanggan ON tb_pelanggan.id_pelanggan = tb_penjualan.id_pelanggan 
    WHERE id_penjualan = '$id'
");
$data = mysqli_fetch_array($query);
?>

<div class="container-fluid px-4">
    <h1 class="mt-4">Detail Penjualan</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active">Detail Penjualan</li>
    </ol>

    <a href="?page=penjualan" class="btn btn-warning mb-3">Kembali</a>

    <form action="" method="post">
        <table class="table table-bordered">
            <tr>
                <td width="200">Nama Pelanggan</td>
                <td width="1">:</td>
                <td><?php echo $data['nama_pelanggan']; ?></td>
            </tr>

            <?php
            // Ambil detail produk dari penjualan
            $produk_query = mysqli_query($koneksi, "
                SELECT * FROM tb_detailpenjualan 
                LEFT JOIN tb_produk ON tb_produk.id_produk = tb_detailpenjualan.id_produk 
                WHERE id_penjualan = '$id'
            ");

            while ($produk = mysqli_fetch_array($produk_query)) {
            ?>
                <tr>
                    <td colspan="3">
                        <strong><?php echo $produk['nama_produk']; ?></strong><br>
                        Harga Satuan: Rp <?php echo number_format($produk['harga_produk'], 0, ',', '.'); ?><br>
                        Jumlah: <?php echo $produk['jumlah_produk']; ?><br>
                        Sub Total: Rp <?php echo number_format($produk['sub_total'], 0, ',', '.'); ?><br>
                    </td>
                </tr>
            <?php
            }
            ?>

            <tr>
                <td colspan="2"><strong>Total</strong></td>
                <td><strong>Rp <?php echo number_format($data['total_harga'], 0, ',', '.'); ?></strong></td>
            </tr>
        </table>
    </form>
</div>
