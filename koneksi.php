<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <link href="https://jsdelivr.net" rel="stylesheet">
    <title>Daftar Siswa</title>
</head>
<body class="p-4">
    <h3>Daftar Siswa</h3>
    <a href="tambah.php" class="btn btn-primary mb-3">Tambah Siswa Baru</a>

    <table class="table table-bordered">
        <thead class="table-light">
            <tr>
                <th>Nama</th>
                <th>No. Presensi</th>
                <th>Kelas</th>
                <th>Foto</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $query = mysqli_query($conn, "SELECT * FROM siswa");
            while($row = mysqli_fetch_array($query)){
            ?>
            <tr>
                <td><?= $row['nama']; ?></td>
                <td><?= $row['no_presensi']; ?></td>
                <td><?= $row['kelas']; ?></td>
                <td><img src="img/<?= $row['foto']; ?>" width="100"></td>
                <td>
                    <a href="edit.php?id=<?= $row['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                    <a href="hapus.php?id=<?= $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">Hapus</a>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</body>
</html>
