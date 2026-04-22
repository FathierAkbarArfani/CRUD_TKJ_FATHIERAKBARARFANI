<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Siswa Baru</title>
    <!-- Kita pakai Bootstrap biar tampilannya rapi mirip gambar -->
    <link href="https://jsdelivr.net" rel="stylesheet">
</head>
<body class="container mt-5">

    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Tambah Siswa Baru</h5>
        </div>
        <div class="card-body">
            <!-- PENTING: enctype harus ada untuk upload foto -->
            <form action="proses_tambah.php" method="POST" enctype="multipart/form-data">
                
                <div class="mb-3">
                    <label class="form-label">Nama</label>
                    <input type="text" name="nama" class="form-control" placeholder="Masukkan nama..." required>
                </div>

                <div class="mb-3">
                    <label class="form-label">No. Presensi</label>
                    <input type="number" name="no_presensi" class="form-control" placeholder="Contoh: 123" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Kelas</label>
                    <input type="text" name="kelas" class="form-control" placeholder="Contoh: XII RPL 1" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Foto</label>
                    <input type="file" name="foto" class="form-control" accept="image/*" required>
                    <div class="form-text">Pilih file gambar (jpg/png).</div>
                </div>

                <hr>
                <div class="d-flex justify-content-between">
                    <a href="index.php" class="btn btn-secondary">Kembali</a>
                    <button type="submit" name="simpan" class="btn btn-primary">Simpan Data</button>
                </div>

            </form>
        </div>
    </div>

</body>
</html>
