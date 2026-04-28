<?php
include "koneksi.php";
if (!isset($_SESSION['users'])) {
  header('location: t_awal.php');
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />

  <!-- Boxicons -->
  <link
    href="https://unpkg.com/boxicons@2.0.9/css/boxicons.min.css"
    rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet" />
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <!-- My CSS -->
  <link rel="stylesheet" href="css/style.css" />
  <link rel="stylesheet" href="css/form_tambah_buku.css">
  <link rel="stylesheet" href="css/select-styles.css">
  <link rel="stylesheet" href="css/search.css">
  <link rel="stylesheet" href="css/alert.css">

  <title>Perpustakaan - Digital</title>
</head>

<body>

  <?php

  if (isset($_SESSION['status']) && $_SESSION['status'] == "success") {
    echo '<script>
          Swal.fire({
            icon: "success",
            title: "Berhasil",
            text: "' . $_SESSION['message'] . '",
            confirmButtonText: "OK"
          });
        </script>';
    unset($_SESSION['status']);
    unset($_SESSION['message']);
  } elseif (isset($_SESSION['status']) && $_SESSION['status'] == "warning") {
    echo '<script>
          Swal.fire({
            icon: "warning",
            title: "Perhatian",
            text: "' . $_SESSION['message'] . '",
            confirmButtonText: "OK"
          });
        </script>';
    unset($_SESSION['status']);
    unset($_SESSION['message']);
  } elseif (isset($_SESSION['status']) && $_SESSION['status'] == "error") {
    echo '<script>
          Swal.fire({
            icon: "error",
            title: "Gagal",
            text: "' . $_SESSION['message'] . '",
            confirmButtonText: "OK"
          });
        </script>';
    unset($_SESSION['status']);
    unset($_SESSION['message']);
  }

  ?>

  <!-- SIDEBAR -->
  <section id="sidebar">
    <a href="#" class="brand" style="margin-top: 20%;">
      <i class="bx bxs-home"></i>
      <span class="text">Perpustakaan Digital</span>
    </a>
    <ul class="side-menu top">
      <?php
      if ($_SESSION['users']['level'] != 'admin') {
      ?>
        <li class="active">
          <a href="?page=db_user">
            <i class="bx bxs-dashboard"></i>
            <span class="text">Dashboard</span>
          </a>
        </li>
        <li>
          <a href="?page=buku_user">
            <i class="bx bxs-book"></i>
            <span class="text">Buku</span>
          </a>
        </li>
        <li>
          <a href="?page=ulasan">
            <i class="bx bxs-comment"></i>
            <span class="text">Ulasan</span>
          </a>
        </li>
        <li>
          <a href="?page=peminjaman_user">
            <i class="bx bx-user"></i>
            <span class="text">Peminjaman</span>
          </a>
        </li>
        <li>
          <a href="?page=kategori_user">
            <i class="bx bxs-shopping-bag-alt"></i>
            <span class="text">Kategori</span>
          </a>
        </li>
      <?php
      } else {
      ?>
        <li class="active">
          <a href="?page=db_admin">
            <i class="bx bxs-dashboard"></i>
            <span class="text">Dashboard</span>
          </a>
        </li>
        <li>
          <a href="?page=kategori">
            <i class="bx bxs-shopping-bag-alt"></i>
            <span class="text">Kategori</span>
          </a>
        </li>
        <li>
          <a href="?page=buku">
            <i class="bx bxs-book"></i>
            <span class="text">Buku</span>
          </a>
        </li>
        </li>
        <li>
          <a href="?page=peminjaman">
            <i class="bx bxs-message-dots"></i>
            <span class="text">Peminjaman</span>
          </a>
        </li>
        <li>
          <a href="?page=ulasan_admin">
            <i class="bx bxs-comment"></i>
            <span class="text">Ulasan</span>
          </a>
        </li>
      <?php
      }
      ?>

    </ul>
    <ul class="side-menu">
      <li>
        <a href="logout.php" class="logout">
          <i class="bx bxs-log-out-circle"></i>
          <span class="text">Logout</span>
        </a>
      </li>

    </ul>
  </section>
  <!-- SIDEBAR -->

  <!-- ... (bagian head dan sidebar) ... -->

  <!-- CONTENT -->
  <section id="content">
    <!-- NAVBAR -->
    <nav>
      <i class="bx bx-menu"></i>
      <a href="#" class="nav-link">Welcome <?php echo $_SESSION['users']['namalengkap']; ?></a>
      <form method="GET" class="search-form">
        <div class="form-input">
          <input type="search" name="search_kategori" placeholder="Cari kategori..." required />
          <button type="submit" class="search-btn">
            <i class="bx bx-search"></i>
          </button>
        </div>
      </form>

      <input type="checkbox" id="switch-mode" hidden />
      <label for="switch-mode" class="switch-mode"></label>
      <a href="#" class="profile">
        <?php echo $_SESSION['users']['namalengkap']; ?>
      </a>
    </nav>
    <!-- NAVBAR -->

    <!-- MAIN -->
    <main>
      <?php
      // Mendapatkan parameter search
      $searchTerm = isset($_GET['search_kategori']) ? $_GET['search_kategori'] : '';

      // Jika ada pencarian
      if (!empty($searchTerm)) {
        echo '<div class="search-results" id="searchResults">';
        echo '<div class="search-results-content">';
        echo '<span class="close-search-results" id="closeSearchResults">&times;</span>'; // Tombol close
        echo '<div class="search-results-header">Hasil Pencarian Kategori untuk "' . htmlspecialchars($searchTerm) . '"</div>';

        // Query untuk mencari kategori dan buku terkait
        $query = mysqli_query($koneksi, "
          SELECT 
              kb.kategoriid, 
              kb.namakategori, 
              b.judul AS judul_buku
          FROM 
              kategoribuku kb
          LEFT JOIN 
              kategoribuku_relasi kbr ON kb.kategoriid = kbr.kategoriid
          LEFT JOIN 
              buku b ON kbr.bukuid = b.bukuid
          WHERE 
              kb.namakategori LIKE '%$searchTerm%'
          ORDER BY 
              kb.namakategori, b.judul
      ");

        if (mysqli_num_rows($query) > 0) {
          $currentKategoriId = null;
          while ($data = mysqli_fetch_array($query)) {
            if ($data['kategoriid'] !== $currentKategoriId) {
              // Tutup <ul> sebelumnya jika ada
              if ($currentKategoriId !== null) {
                echo '</ul>';
                echo '</div>'; // Tutup search-result-item sebelumnya
              }
              // Mulai item kategori baru
              echo '<div class="search-result-item">';
              echo '<div class="result-title">' . htmlspecialchars($data['namakategori']) . '</div>';
              echo '<div class="result-meta">ID Kategori: ' . htmlspecialchars($data['kategoriid']) . '</div>';
              echo '<ul class="book-list">';
              $currentKategoriId = $data['kategoriid'];
            }
            // Tambahkan buku ke daftar jika ada
            if ($data['judul_buku']) {
              echo '<li>' . htmlspecialchars($data['judul_buku']) . '</li>';
            } else if ($data['judul_buku'] === null && $currentKategoriId === $data['kategoriid']) {
              // Jika kategori tidak memiliki buku, tampilkan pesan ini sekali per kategori
              // Ini akan muncul jika kategori ditemukan tapi tidak ada relasi buku
              // Pastikan ini hanya muncul sekali per kategori tanpa buku
              $check_books_query = mysqli_query($koneksi, "SELECT COUNT(*) FROM kategoribuku_relasi WHERE kategoriid = " . $data['kategoriid']);
              $num_books = mysqli_fetch_row($check_books_query)[0];
              if ($num_books == 0) {
                echo '<li>Tidak ada buku dalam kategori ini.</li>';
              }
            }
          }
          // Tutup <ul> dan <div> terakhir
          if ($currentKategoriId !== null) {
            echo '</ul>';
            echo '</div>';
          }
        } else {
          echo '<div class="search-result-item">Tidak ada hasil ditemukan untuk kategori atau buku.</div>';
        }
        echo '</div>'; // Tutup search-results-content
        echo '</div>'; // Tutup search-results
      }

      // Tampilkan konten utama
      $page = isset($_GET['page']) ? $_GET['page'] : 'home';
      if (file_exists($page . '.php')) {
        include $page . '.php';
      } else {
        include 'home.php';
      }
      ?>
    </main>
    <!-- MAIN -->
  </section>
  <!-- CONTENT -->

  <!-- ... (bagian script) ... -->


  <script src="js/merged.js"></script>
  <script src="js/search.js"></script>
  <script src="js/alert.js"></script>

</html>