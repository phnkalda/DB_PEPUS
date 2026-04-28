<?php
session_start();
$id = $_GET['id'];
$uploadDir = 'img/uploads/';

// Ambil data buku dulu untuk tahu nama file foto
$result = mysqli_query($koneksi, "SELECT foto FROM buku WHERE bukuid = $id");
$data = mysqli_fetch_assoc($result);

if ($data) {
    $foto = $data['foto'];

    // Hapus file foto jika ada
    if (!empty($foto)) {
        $fotoPath = $uploadDir . $foto;
        if (file_exists($fotoPath)) {
            unlink($fotoPath); // Hapus file dari folder
        }
    }

    // Hapus data dari tabel
    $query = mysqli_query($koneksi, "DELETE FROM buku WHERE bukuid = $id");

    if ($query) {
        $_SESSION['status'] = "success";
        $_SESSION['message'] = "Data Buku dan Foto Berhasil Dihapus.";
    } else {
        $_SESSION['status'] = "error";
        $_SESSION['message'] = "Gagal menghapus data buku.";
    }
} else {
    $_SESSION['status'] = "error";
    $_SESSION['message'] = "Data tidak ditemukan.";
}

header("Location: ?page=buku");
exit;
