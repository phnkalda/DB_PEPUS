<form method="post" class="form-tambah-buku">
    <?php
    // Inisialisasi variabel
    $status_peminjaman = 'dipinjamkan'; // Ubah status peminjaman sesuai dengan ENUM

    if (isset($_POST['submit'])) {
        $bukuid          = $_POST['bukuid'];
        $userid          = $_SESSION['users']['userid'];
        $tanggal_peminjaman = date('Y-m-d'); // Mengambil tanggal hari ini
        $tanggal_kembali  = date('Y-m-d', strtotime('+7 days')); // Mengatur tanggal kembali 7 hari dari sekarang

        // Query untuk memasukkan data peminjaman
        $query = mysqli_query($koneksi, "INSERT INTO peminjaman (userid, bukuid, tanggalpeminjaman, tanggalpengembalian, statuspeminjaman) 
                                          VALUES ('$userid', '$bukuid', '$tanggal_peminjaman', '$tanggal_kembali', '$status_peminjaman')");

        // Debugging: Cek apakah query berhasil
        if ($query) {
            $_SESSION['status'] = "success";
            $_SESSION['message'] = "Buku Berhasil Dipinjam.";
            header("Location: ?page=db_user");
            exit;
        } else {
            // Menyimpan pesan kesalahan ke dalam session jika query gagal
            $_SESSION['status'] = "error";
            $_SESSION['error'] = "Peminjaman Buku Gagal: " . mysqli_error($koneksi);
        }
    }
    ?>

    <div class="form-group">
        <label for="judul">Pilih Buku</label>
        <select name="bukuid" class="" required onchange="this.form.submit()">
            <option value="">-- Pilih Buku --</option>
            <?php
            $buk = mysqli_query($koneksi, "SELECT * FROM buku");
            while ($buku = mysqli_fetch_array($buk)) {
            ?>
                <option value="<?php echo $buku['bukuid']; ?>" <?php if (isset($_POST['bukuid']) && $_POST['bukuid'] == $buku['bukuid']) echo 'selected'; ?>><?php echo $buku['judul']; ?></option>
            <?php
            }
            ?>
        </select>
    </div>

    <div class="form-group">
        <label for="namalengkap">Nama Peminjam</label>
        <input type="text" id="namalengkap" name="namalengkap" value="<?php echo $_SESSION['users']['namalengkap']; ?>" required>
    </div>

    <div class="form-group">
        <label for="userid">User ID</label>
        <input type="text" id="userid" name="userid" value="<?php echo $_SESSION['users']['userid']; ?>" required>
    </div>

    <div class="form-group">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="<?php echo $_SESSION['users']['email']; ?>" required>
    </div>

    <div class="form-group">
        <label for="alamat">Alamat</label>
        <input type="text" id="alamat" name="alamat" value="<?php echo $_SESSION['users']['alamat']; ?>" required>
    </div>

    <div class="form-group">
        <label for="tanggalpeminjaman">Tanggal Peminjaman</label>
        <input type="date" id="tanggalpeminjaman" name="tanggalpeminjaman" value="<?php echo date('Y-m-d'); ?>" required readonly>
    </div>

    <div class="form-group">
        <label for="tanggalpengembalian">Tanggal Pengembalian</label>
        <input type="date" id="tanggalpengembalian" name="tanggalpengembalian" value="<?php echo date('Y-m-d', strtotime('+7 days')); ?>" required readonly>
    </div>

    <div class="form-group">
        <label for="statuspeminjaman">Status Peminjaman</label>
        <input type="text" id="statuspeminjaman" name="statuspeminjaman" value="<?php echo $status_peminjaman; ?>" required readonly>
    </div>

    <div class="form-submit">
        <button type="submit" name="submit" class="btn-submit">Pinjam Buku</button>
    </div>
</form>