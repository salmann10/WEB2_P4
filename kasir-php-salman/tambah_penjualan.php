<?php
if (isset($_POST['id_pelanggan'])) {
    $id_pelanggan = $_POST['id_pelanggan'];
    $produk = $_POST['produk'];
    $total = 0;
    $tanggal = date('Y/m/d');

    // Insert data ke tabel penjualan
    $insertPenjualan = mysqli_query($koneksi, "
        INSERT INTO tb_penjualan (tanggal_penjualan, id_pelanggan) 
        VALUES ('$tanggal', '$id_pelanggan')
    ");

    // Ambil ID penjualan terakhir
    $getLast = mysqli_query($koneksi, "SELECT * FROM tb_penjualan ORDER BY id_penjualan DESC LIMIT 1");
    $dataLast = mysqli_fetch_array($getLast);
    $id_penjualan = $dataLast['id_penjualan'];

    // Loop produk yang dibeli
    foreach ($produk as $key => $value) {
        // Ambil data produk
        $pr = mysqli_fetch_array(mysqli_query($koneksi, "SELECT * FROM tb_produk WHERE id_produk='$key'"));

        if ($value > 0) {
            $sub_total = $value * $pr['harga_produk'];
            $total += $sub_total;

            // Masukkan ke tabel detail penjualan
            mysqli_query($koneksi, "
                INSERT INTO tb_detailpenjualan (id_penjualan, id_produk, jumlah_produk, sub_total) 
                VALUES ('$id_penjualan', '$key', '$value', '$sub_total')
            ");

            // Kurangi stok produk
            mysqli_query($koneksi, "
                UPDATE tb_produk SET stok_produk = stok_produk - $value 
                WHERE id_produk = '$key'
            ");
        }
    }

    // Update total harga penjualan
    $updateTotal = mysqli_query($koneksi, "
        UPDATE tb_penjualan SET total_harga = '$total' 
        WHERE id_penjualan = '$id_penjualan'
    ");

    if ($insertPenjualan && $updateTotal) {
        echo "<script>alert('Data berhasil disimpan'); location.href='?page=penjualan';</script>";
    } else {
        echo "<script>alert('Data gagal disimpan');</script>";
    }
}
?>
<div class="container-fluid px-4">
    <h1 class="mt-4">Tambah Penjualan</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active">Tambah Penjualan</li>
    </ol>

    <a href="?page=penjualan" class="btn btn-warning mb-3">Kembali</a>

    <form action="" method="post">
        <table class="table table-bordered">
            <tr>
                <td width="200">Nama Pelanggan</td>
                <td width="1">:</td>
                <td>
                    <select class="form-control form-select" name="id_pelanggan" required>
                        <option value="">-- Pilih Pelanggan --</option>
                        <?php
                        $pelanggan = mysqli_query($koneksi, "SELECT * FROM tb_pelanggan");
                        while ($p = mysqli_fetch_array($pelanggan)) {
                            echo '<option value="' . $p['id_pelanggan'] . '">' . $p['nama_pelanggan'] . '</option>';
                        }
                        ?>
                    </select>
                </td>
            </tr>

            <?php
            // Ambil data produk
            $produk = mysqli_query($koneksi, "SELECT * FROM tb_produk");
            while ($p = mysqli_fetch_array($produk)) {
            ?>
                <tr>
                    <td colspan="2"><?php echo $p['nama_produk']; ?> <br>
                        <small class="text-muted">(Stok: <?php echo $p['stok_produk']; ?> | Harga: Rp <?php echo number_format($p['harga_produk'], 0, ',', '.'); ?>)</small>
                    </td>
                    <td>
                        <input 
                            class="form-control" 
                            type="number" 
                            name="produk[<?php echo $p['id_produk']; ?>]" 
                            min="0" 
                            max="<?php echo $p['stok_produk']; ?>" 
                            value="0"
                        >
                    </td>
                </tr>
            <?php
            }
            ?>

            <tr>
                <td colspan="2"></td>
                <td>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <button type="reset" class="btn btn-secondary">Batal</button>
                </td>
            </tr>
        </table>
    </form>
</div>
            