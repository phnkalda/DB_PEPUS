<?php

if (isset($_SESSION['users']['level']) && $_SESSION['users']['level'] == 'peminjam' && isset($_GET['page']) && $_GET['page'] == 'peminjaman') {
  header('location: index.php');
  exit();
}
?>

<div class="head-title">
  <div class="left">
    <h1>Peminjam Buku</h1>
    <ul class="breadcrumb">
      <li>
        <a href="#">Peminjam</a>
      </li>
      <li><i class="bx bx-chevron-right"></i></li>
      <li>
        <a class="active" href="?page=home">Home</a>
      </li>
    </ul>
  </div>
  <a href="laporan.php" class="btn-download">
    <i class="bx bxs-cloud-download"></i>
    <span class="text">Download Laporan</span>
  </a>
</div>


<div class="table-data">
  <div class="order">
    <div class="head">
      <h3>Daftar Peminjam</h3>
    </div>

    <table>
      <thead>
        <tr>
          <th>No</th>
          <th>Nama</th>
          <th>NoTelp</th>
          <th>Alamat</th>
          <th>Judul Buku</th>
          <th>Tanggal Peminjaman</th>
          <th>Tanggal Pengembalian</th>
          <th>Status Peminjaman</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <?php
      $i = 1;
      $querry = mysqli_query($koneksi, " SELECT * FROM peminjaman LEFT JOIN users on users.userid = peminjaman.userid LEFT JOIN buku on buku.bukuid = peminjaman.bukuid");
      while ($data = mysqli_fetch_array($querry)) {

      ?>

        <tbody>
          <tr>
            <td><?php echo $i++; ?></td>
            <td><?php echo $data['namalengkap']; ?></td>
            <td><?php echo $data['notelp']; ?></td>
            <td><?php echo $data['alamat']; ?></td>
            <td><?php echo $data['judul']; ?></td>
            <td><?php echo $data['tanggalpeminjaman']; ?></td>
            <td><?php echo $data['tanggalpengembalian']; ?></td>
            <td><?php echo $data['statuspeminjaman']; ?></td>
            <td>
              <a href="?page=ubah_peminjaman&&id=<?php echo $data['peminjamanid']; ?>" class="status process">Ubah</a>
            </td>
          </tr>
        </tbody>
      <?php
      }
      ?>

    </table>
  </div>
</div>