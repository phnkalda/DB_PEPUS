<?php
include "koneksi.php";

// Cek apakah ada query pencarian
if (isset($_GET['query'])) {
    $searchTerm = $_GET['query'];

    // Query untuk mencari kategori berdasarkan nama
    $query = mysqli_query($koneksi, "SELECT * FROM kategoribuku WHERE namakategori LIKE '%$searchTerm%'");

    // Cek apakah ada hasil
    if (mysqli_num_rows($query) > 0) {
        echo '<h2>Hasil Pencarian untuk: ' . htmlspecialchars($searchTerm) . '</h2>';
        echo '<ul>';
        while ($data = mysqli_fetch_array($query)) {
            echo '<li>' . htmlspecialchars($data['namakategori']) . ' (ID: ' . htmlspecialchars($data['kategoriid']) . ')</li>';
        }
        echo '</ul>';
    } else {
        echo '<p>Tidak ada kategori yang ditemukan.</p>';
    }
} else {
    echo '<p>Masukkan kata kunci untuk pencarian.</p>';
}
?>
