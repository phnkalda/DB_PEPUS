<div class="head-title">
          <div class="left">
              <h1>Kategori Buku</h1>
              <ul class="breadcrumb">
                <li>
                  <a href="#">Kategori</a>
                </li>
                <li><i class="bx bx-chevron-right"></i></li>
                <li>
                  <a class="active" href="?page=home">Home</a>
                </li>
              </ul>
            </div>
          </div>
<div class="table-data">
          <div class="order">
            <div class="head">
              <h3>Kategori Buku</h3>
              </div>
            
            <table>
              <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Kategori</th>
                </tr>
              </thead>
              <?php
              $i = 1;
              $querry = mysqli_query($koneksi, " SELECT * FROM kategoribuku");
              while($data = mysqli_fetch_array($querry)) {

                ?>
            
            <tbody>
                <tr>
                    <td><?php echo $i++; ?></td>
                    <td><?php echo $data['namakategori'];?></td>
                </tr>
              </tbody>
            <?php
              } 
              ?>
            
            </table>
          </div>
          <div class="todo">
            <div class="head">
              <h3>Kategori & Buku</h3>
            </div>
            <?php
              $i = 1;
              $querry = mysqli_query($koneksi, " SELECT * FROM kategoribuku_relasi LEFT JOIN kategoribuku on kategoribuku.kategoriid  = kategoribuku_relasi.kategoriid LEFT JOIN buku on buku.bukuid = kategoribuku_relasi.bukuid");
              while($data = mysqli_fetch_array($querry)) {

                ?>
            <ul class="todo-list">
              <li class="completed">
                  <?php echo $data['namakategori'];?> || <?php echo $data['judul'];?>
              </li>
            </ul>
            <?php
              } 
              ?>
          </div>
        </div> 