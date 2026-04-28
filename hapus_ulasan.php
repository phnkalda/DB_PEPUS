          <div class="head-title">
            <div class="left">
              <h1>Dashboard</h1>
              <ul class="breadcrumb">
                <li>
                  <a href="#">Dashboard</a>
                </li>
                <li><i class="bx bx-chevron-right"></i></li>
                <li>
                  <a class="active" href="?page=db_user">Home</a>
                </li>
                <a href="?page=tambah_peminjaman" class="btn-download">
                  <i class="bx bxs-book"></i>
                  <span class="text">Pinjam Buku</span>
                </a>
              </ul>
              
            </div>
            
          </div>

        <ul class="box-info">
          <li>
            <i class="bx bxs-book"></i>
            <span class="text">
              <h3><?php
              echo mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM buku"));
              ?></h3>
              <p>Jumlah Buku</p>
            </span>
          </li>
          <li>
            <i class="bx bxs-shopping-bag-alt"></i>
            <span class="text">
            <h3><?php
              echo mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM kategoribuku"));
              ?></h3>
              <p>Jumlah Kategori</p>
            </span>
          </li>
          <li>
            <i class="bx bxs-comment"></i>
            <span class="text">
            <h3><?php
              echo mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM ulasanbuku"));
              ?></h3>
              <p>Total Ulasan</p>
            </span>
          </li>
        </ul>

<div class="table-data">
  <div class="order">
    <div class="head">
      <h3>Daftar Buku</h3>
    </div>

    <table>
      <thead>
        <tr>
          <th>No</th>
          <th>Foto</th>
          <th>Judul Buku</th>
          <th>Nama Penulis</th>
          <th>Kategori</th>
        </tr>
      </thead>
      <?php
      $i = 1;
      $querry = mysqli_query($koneksi, " SELECT * FROM kategoribuku_relasi LEFT JOIN kategoribuku on kategoribuku.kategoriid = kategoribuku_relasi.kategoriid LEFT JOIN buku on buku.bukuid = kategoribuku_relasi.bukuid");
      while ($data = mysqli_fetch_array($querry)) {

      ?>
        <tbody>
          <tr>
            <td><?php echo $i++; ?></td>
            <td>
              <img src="<?= !empty($data['foto']) ? 'img/uploads/' . $data['foto'] : 'img/placeholder.webp' ?>" alt="<?php echo $data['judul']; ?>">
            </td>
            <td><?php echo $data['judul']; ?></td>
            <td><?php echo $data['penulis']; ?></td>
            <td><?php echo $data['namakategori'];?></td>

          </tr>
        </tbody>
      <?php
      }
      ?>

    </table>
  </div>
</div>