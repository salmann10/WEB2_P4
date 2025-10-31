<div class="container-fluid px-4">
    <h1 class="mt-4">Data User</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active">Daftar User</li>
    </ol>

    <a href="?page=tambah_user" class="btn btn-primary mb-3">Tambah User</a>

    <table class="table table-bordered">
        <tr>
            <th width="50">No</th>
            <th>Nama</th>
            <th>Username</th>
            <th>Level</th>
            <th width="150">Aksi</th>
        </tr>

        <?php
        $no = 1;
        $query = mysqli_query($koneksi, "SELECT * FROM tb_user ORDER BY id_user DESC");
        while ($data = mysqli_fetch_array($query)) {
        ?>
            <tr>
                <td><?php echo $no++; ?></td>
                <td><?php echo $data['nama']; ?></td>
                <td><?php echo $data['username']; ?></td>
                <td><?php echo $data['level']; ?></td>
                <td>
                    <a href="?page=edit_user&id=<?php echo $data['id_user']; ?>" class="btn btn-warning btn-sm">Ubah</a>
                    <a href="?page=hapus_user&id=<?php echo $data['id_user']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus data ini?');">Hapus</a>
                </td>
            </tr>
        <?php
        }
        ?>
    </table>
</div>
