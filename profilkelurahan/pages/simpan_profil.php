<?php
include '../koneksi.php'; // pastikan file koneksi sudah benar

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ambil data dari form
    $deskripsi = mysqli_real_escape_string($koneksi, $_POST['deskripsi']);
    $visi = mysqli_real_escape_string($koneksi, $_POST['visi']);
    $misi = mysqli_real_escape_string($koneksi, $_POST['misi']);

    // Update data profil kelurahan
    $query = "UPDATE profil_kelurahan 
              SET deskripsi = '$deskripsi', visi = '$visi', misi = '$misi' 
              WHERE id = 1";

    if (mysqli_query($koneksi, $query)) {
        echo "Data berhasil disimpan";
    } else {
        echo "Terjadi kesalahan: " . mysqli_error($koneksi);
    }
}
?>
