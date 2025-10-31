<?php
$id = $_GET['id'];
$query = mysqli_query($koneksi, "DELETE FROM tb_user WHERE id_user='$id'");

if ($query) {
    echo "<script>alert('User berhasil dihapus');location.href='?page=user';</script>";
} else {
    echo "<script>alert('Gagal menghapus user');location.href='?page=user';</script>";
}
?>
