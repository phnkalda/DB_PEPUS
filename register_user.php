<?php
include "koneksi.php";
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Laporan Peminjaman</title>
<link rel="stylesheet" href="css/laporan.css">
</head>
<body>

  <h1>Laporan Peminjaman</h1>
  <button class="btn-print" onclick="window.print()">Cetak Laporan</button>
  <table>
    <thead>
      <tr>
        <th>No</th>
        <th>Nama</th>
        <th>Alamat</th>
        <th>Email</th>
        <th>No Telp</th>
        <th>Judul Buku</th>
        <th>Tanggal Peminjaman</th>
        <th>Tanggal Pengembalian</th>
        <th>Status Peminjaman</th>
      </tr>
    </thead>
    <tbody>
      <?php
    $i = 1;
    $querry = mysqli_query($koneksi, "SELECT * FROM peminjaman LEFT JOIN users ON users.userid = peminjaman.userid LEFT JOIN buku ON buku.bukuid = peminjaman.bukuid");
    while($data = mysqli_fetch_array($querry)) {
    ?>
      <tr>
        <td><?php echo $i++; ?></td>
        <td><?php echo $data['namalengkap'];?></td>
        <td><?php echo $data['alamat'];?></td>
        <td><?php echo $data['email'];?></td>
        <td><?php echo $data['notelp'];?></td>
        <td><?php echo $data['judul'];?></td>
        <td><?php echo $data['tanggalpeminjaman'];?></td>
        <td><?php echo $data['tanggalpengembalian'];?></td>
        <td><?php echo $data['statuspeminjaman'];?></td>
      </tr>
    <?php } ?>
  </table>

</body>
</html>
