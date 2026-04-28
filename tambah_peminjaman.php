<?php

if (isset($_SESSION['users']['level']) && $_SESSION['users']['level'] == 'peminjam' && isset($_GET['page']) && $_GET['page'] == 'peminjaman') {
  header('location: index.php');
  exit();
}

// Pastikan session sudah dimulai dan user sudah login
if (!isset($_SESSION['users']) || !isset($_SESSION['users']['userid'])) {
    // Redirect ke halaman login jika user belum login
    header('location: login_user.php'); // Sesuaikan dengan halaman login user Anda
    exit();
}

$loggedInUserId = $_SESSION['users']['userid']; // Ambil ID user yang sedang login

?>

<div class="head-title">
  <div class="left">
    <h1>Peminjaman Saya</h1> <!-- Ubah judul menjadi "Peminjaman Saya" -->
    <ul class="breadcrumb">
      <li>
        <a href="#">Peminjaman</a>
      </li>
      <li><i class="bx bx-chevron-right"></i></li>
      <li>
        <a class="active" href="?page=home">Home</a>
      </li>
    </ul>
  </div>
  <!-- Tombol download laporan mungkin tidak relevan untuk user biasa, bisa dihapus atau disesuaikan -->
  <!-- <a href="laporan.php" class="btn-download">
    <i class="bx bxs-cloud-download"></i>
    <span class="text">Download Laporan</span>
  </a> -->
</div>


<div class="table-data">
  <div class="order">
    <div class="head">
      <h3>Daftar Peminjaman Saya</h3> <!-- Ubah judul tabel -->
    </div>

    <table>
      <thead>
        <tr>
          <th>No</th>
          <th>Judul Buku</th>
          <th>Tanggal Peminjaman</th>
          <th>Tanggal Pengembalian</th>
          <th>Status Peminjaman</th>
        </tr>
      </thead>
      <?php
      $i = 1;
      // Modifikasi query untuk hanya menampilkan peminjaman oleh user yang sedang login
      $querry = mysqli_query($koneksi, " SELECT * FROM peminjaman 
                                          LEFT JOIN buku ON buku.bukuid = peminjaman.bukuid
                                          WHERE peminjaman.userid = '$loggedInUserId'"); // Filter berdasarkan userid
      while ($data = mysqli_fetch_array($querry)) {

      ?>

        <tbody>
          <tr>
            <td><?php echo $i++; ?></td>
            <td><?php echo $data['judul']; ?></td>
            <td><?php echo $data['tanggalpeminjaman']; ?></td>
            <td><?php echo $data['tanggalpengembalian']; ?></td>
            <td><?php echo $data['statuspeminjaman']; ?></td>
          </tr>
        </tbody>
      <?php
      }
      ?>

    </table>
  </div>
</div>
