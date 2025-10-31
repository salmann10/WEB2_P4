<?php
$id = $_GET['id'];
$query = mysqli_query($koneksi, "SELECT * FROM tb_user WHERE id_user='$id'");
$data = mysqli_fetch_array($query);
?>

<div class="container-fluid px-4">
    <h1 class="mt-4">Ubah User</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active">Edit User</li>
    </ol>

    <a href="?page=user" class="btn btn-warning mb-3">Kembali</a>

    <form action="" method="post">
        <table class="table table-bordered">
            <tr>
                <td>Nama</td>
                <td><input type="text" name="nama" class="form-control" value="<?php echo $data['nama']; ?>" required></td>
            </tr>
            <tr>
                <td>Username</td>
                <td><input type="text" name="username" class="form-control" value="<?php echo $data['username']; ?>" required></td>
            </tr>
            <tr>
                <td>Password (kosongkan jika tidak diganti)</td>
                <td><input type="password" name="password" class="form-control"></td>
            </tr>
            <tr>
                <td>Level</td>
                <td>
                    <select name="level" class="form-control">
                        <option value="admin" <?= $data['level']=='admin'?'selected':''; ?>>Admin</option>
                        <option value="petugas" <?= $data['level']=='petugas'?'selected':''; ?>>Petugas</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td></td>
                <td><button type="submit" name="update" class="btn btn-primary">Update</button></td>
            </tr>
        </table>
    </form>

    <?php
    if (isset($_POST['update'])) {
        $nama = $_POST['nama'];
        $username = $_POST['username'];
        $level = $_POST['level'];

        if (!empty($_POST['password'])) {
            $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
            $query = mysqli_query($koneksi, "UPDATE tb_user SET nama='$nama', username='$username', password='$password', level='$level' WHERE id_user='$id'");
        } else {
            $query = mysqli_query($koneksi, "UPDATE tb_user SET nama='$nama', username='$username', level='$level' WHERE id_user='$id'");
        }

        if ($query) {
            echo "<script>alert('Data berhasil diupdate');location.href='?page=user';</script>";
        } else {
            echo "<script>alert('Gagal update data');</script>";
        }
    }
    ?>
</div>
