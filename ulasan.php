<div class="head-title">
  <div class="left">
    <h1>Kategori Buku</h1>
    <ul class="breadcrumb">
      <li>
        <a href="#">Tambah Kategori Buku</a>
      </li>
      <li><i class="bx bx-chevron-right"></i></li>
      <li>
        <a class="active" href="?page=kategori">Kategori</a>
      </li>
    </ul>
  </div>
</div>
</div>

<form method="post" class="form-tambah-buku">
  <?php
  if (isset($_POST['submit'])) {
    $namakategori          = $_POST['namakategori'];


    $query = mysqli_query($koneksi, "INSERT INTO kategoribuku (namakategori) 
                  VALUES ('$namakategori')");

    if ($query) {
      $_SESSION['status'] = "success";
      $_SESSION['message'] = "Tambah Kategori Buku Berhasil.";
      header("Location: ?page=kategori");
      exit();
    } else {
      $_SESSION['status'] = "error";
      $_SESSION['message'] = "Tambah Kategori Buku Tidak Berhasil.";
      header("Location: ?page=tambah_kategori");
      exit();
    }
  }
  ?>

  <div class="form-group">
    <label for="namakategori">Nama Kategori</label>
    <input type="text" id="namakategori" name="namakategori" placeholder="Masukkan Nama Kategori Buku" required>
  </div>
  <div class="form-submit">
    <button type="submit" name="submit" class="btn-submit">Tambah Kategori</button>
  </div>
</form>