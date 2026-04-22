<?php
// Hubungkan ke database
include 'koneksi.php';

if (isset($_POST['simpan'])) {
    $nama = $_POST['nama'];
    $no_presensi = $_POST['no_presensi'];
    $kelas = $_POST['kelas'];

    // Ambil data foto
    $foto_nama = $_FILES['foto']['name'];
    $foto_tmp  = $_FILES['foto']['tmp_name'];
    
    // Tentukan lokasi penyimpanan (folder img/)
    $path = "img/" . $foto_nama;

    // 1. Pindahkan file foto ke folder img/
    if (move_uploaded_file($foto_tmp, $path)) {
        
        // 2. Jika berhasil upload, simpan data ke database
        $query = "INSERT INTO siswa (nama, no_presensi, kelas, foto) 
                  VALUES ('$nama', '$no_presensi', '$kelas', '$foto_nama')";
        
        $hasil = mysqli_query($conn, $query);

        if ($hasil) {
            // Jika berhasil, balik lagi ke halaman utama (index.php)
            header("Location: index.php?status=sukses");
        } else {
            // Jika gagal simpan database
            echo "Gagal menyimpan ke database: " . mysqli_error($conn);
        }

    } else {
        // Jika gagal upload foto
        echo "Gagal mengunggah foto. Pastikan folder 'img' sudah kamu buat!";
    }
} else {
    // Jika mencoba akses file ini tanpa klik tombol simpan
    header("Location: index.php");
}
?>
