<?php
$id = $_GET['id'];

// Hapus data detail penjualan terlebih dahulu (karena relasi ke tb_penjualan)
$query_detail = mysqli_query($koneksi, "DELETE FROM tb_detailpenjualan WHERE id_penjualan = '$id'");

// Setelah itu hapus data di tabel penjualan
$query_penjualan = mysqli_query($koneksi, "DELETE FROM tb_penjualan WHERE id_penjualan = '$id'");

if ($query_penjualan && $query_detail) {
    echo '<script>
        alert("Data berhasil dihapus");
        location.href="?page=penjualan";
    </script>';
} else {
    echo '<script>
        alert("Data gagal dihapus");
        location.href="?page=penjualan";
    </script>';
}
?>
