<div class="head-title">
  <div class="left">
    <h1>Data Buku</h1>
    <ul class="breadcrumb">
      <li>
        <a href="#">Tambah Data Buku</a>
      </li>
      <li><i class="bx bx-chevron-right"></i></li>
      <li>
        <a class="active" href="?page=buku">Buku</a>
      </li>
    </ul>
  </div>
</div>
</div>

<form method="post" class="form-tambah-buku" enctype="multipart/form-data">
  <?php
  if (isset($_POST['submit'])) {
    $judul       = mysqli_real_escape_string($koneksi, $_POST['judul']);
    $penulis     = mysqli_real_escape_string($koneksi, $_POST['penulis']);
    $penerbit    = mysqli_real_escape_string($koneksi, $_POST['penerbit']);
    $tahunterbit = mysqli_real_escape_string($koneksi, $_POST['tahunterbit']);
    $kategori_ids = isset($_POST['kategori']) ? $_POST['kategori'] : []; // Ambil array kategori yang dipilih

    $foto        = $_FILES['foto']['name'];
    $tmp         = $_FILES['foto']['tmp_name'];
    $allowed_ext = ['jpg', 'jpeg', 'png', 'gif'];
    $ext         = strtolower(pathinfo($foto, PATHINFO_EXTENSION));

    // Validasi ekstensi
    if (!in_array($ext, $allowed_ext)) {
      $_SESSION['message'] = "Ekstensi file tidak valid. Hanya diperbolehkan: " . implode(', ', $allowed_ext);
      $_SESSION['status'] = "error";
      header("location: ?page=tambah_buku");
      exit();
    }

    // Validasi ukuran file (maks 2MB)
    if ($_FILES['foto']['size'] > 2000000) {
      $_SESSION['message'] = "Ukuran file terlalu besar. Maksimal 2MB.";
      $_SESSION['status'] = "error";
      header("location: ?page=tambah_buku");
      exit();
    }

    // Generate nama unik dan pindahkan file
    $newFileName = uniqid() . '.' . $ext;
    $uploadDir = 'img/uploads/';
    $uploadPath = $uploadDir . $newFileName;

    // Cek apakah direktori upload ada, jika tidak buat
    if (!is_dir($uploadDir)) {
      mkdir($uploadDir, 0755, true);
    }

    if (!move_uploaded_file($tmp, $uploadPath)) {
      $_SESSION['message'] = "Gagal mengunggah file.";
      $_SESSION['status'] = "error";
      header("location: ?page=tambah_buku");
      exit();
    }

    // Simpan ke database
    $query_buku = mysqli_query($koneksi, "INSERT INTO buku (judul, penulis, penerbit, tahunterbit, foto) 
                  VALUES ('$judul', '$penulis', '$penerbit', '$tahunterbit', '$newFileName')");

    if ($query_buku) {
      $bukuid = mysqli_insert_id($koneksi); // Ambil ID buku yang baru saja ditambahkan

      // Simpan relasi kategori
      foreach ($kategori_ids as $kategori_id) {
        mysqli_query($koneksi, "INSERT INTO kategoribuku_relasi (bukuid, kategoriid) VALUES ('$bukuid', '$kategori_id')");
      }

      $_SESSION['message'] = "Data Buku dan Kategori Berhasil Ditambahkan.";
      $_SESSION['status'] = "success";
      header("location: ?page=buku");
      exit();
    } else {
      $_SESSION['message'] = "Tambah Data Buku Tidak Berhasil.";
      $_SESSION['status'] = "error";
      header("location: ?page=tambah_buku");
      exit();
    }
  }
  ?>

  <div class="form-group">
    <label for="judul">Judul Buku</label>
    <input type="text" id="judul" name="judul" placeholder="Masukkan Judul Buku" required>
  </div>
  <div class="form-group">
    <label for="penulis">Penulis</label>
    <input type="text" id="penulis" name="penulis" placeholder="Masukkan Nama Penulis" required>
  </div>
  <div class="form-group">
    <label for="penerbit">Penerbit</label>
    <input type="text" id="penerbit" name="penerbit" placeholder="Masukkan Nama Penerbit" required>
  </div>
  <div class="form-group">
    <label for="tahunterbit">Tahun Terbit</label>
    <input type="number" id="tahunterbit" name="tahunterbit" placeholder="Masukkan Tahun Terbit" required>
  </div>
  <div class="form-group">
    <label for="foto">Foto Buku</label>
    <input type="file" id="foto" name="foto" accept="image/*">
  </div>
  <div class="form-group">
    <label for="kategori">Kategori</label>
    <select name="kategori[]" id="kategori" multiple required>
      <?php
      $query_kategori = mysqli_query($koneksi, "SELECT * FROM kategoribuku");
      while ($kategori = mysqli_fetch_array($query_kategori)) {
        echo '<option value="' . $kategori['kategoriid'] . '">' . $kategori['namakategori'] . '</option>';
      }
      ?>
    </select>
  </div>

  <div class="form-submit">
    <button type="submit" name="submit" class="btn-submit">Tambah Buku</button>
  </div>
</form>
