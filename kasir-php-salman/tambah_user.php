<div class="container-fluid px-4">
    <h1 class="mt-4">Tambah User</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active">Tambah User</li>
    </ol>

    <a href="?page=user" class="btn btn-warning mb-3">Kembali</a>

    <form action="" method="post">
        <table class="table table-bordered">
            <tr>
                <td width="200">Nama</td>
                <td><input type="text" name="nama" class="form-control" required></td>
            </tr>
            <tr>
                <td>Username</td>
                <td><input type="text" name="username" class="form-control" required></td>
            </tr>
            <tr>
                <td>Password</td>
                <td><input type="password" name="password" class="form-control" required></td>
            </tr>
            <tr>
                <td>Level</td>
                <td>
                    <select name="level" class="form-control" required>
                        <option value="">-- Pilih Level --</option>
                        <option value="admin">Admin</option>
                        <option value="petugas">Petugas</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td></td>
                <td>
                    <button type="submit" name="simpan" class="btn btn-primary">Simpan</button>
                    <button type="reset" class="btn btn-secondary">Batal</button>
                </td>
            </tr>
        </table>
    </form>

    <?php
    if (isset($_POST['simpan'])) {
        $nama = $_POST['nama'];
        $username = $_POST['username'];
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $level = $_POST['level'];

        $query = mysqli_query($koneksi, "INSERT INTO tb_user (nama, username, password, level) VALUES ('$nama', '$username', '$password', '$level')");
        if ($query) {
            echo "<script>alert('User berhasil ditambahkan');location.href='?page=user';</script>";
        } else {
            echo "<script>alert('Gagal menambah user');</script>";
        }
    }
    ?>
</div>
