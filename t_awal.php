<?php
include "koneksi.php";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Users - Perpustakaan Digital</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        .auth-body {
            background: #f5f5f5;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .auth-container {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            width: 350px;
            text-align: center;
        }

        .input-group {
            margin-bottom: 1rem;
            position: relative;
        }

        .input-group label {
            display: block;
            text-align: left;
            margin-bottom: 0.5rem;
            font-weight: 600;
        }

        .input-group input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            box-sizing: border-box;
        }

        .password-container {
            position: relative;
        }

        .password-toggle {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #666;
        }

        button {
            background: #4CAF50;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 5px;
            cursor: pointer;
            width: 100%;
            font-size: 16px;
            margin-top: 1rem;
        }

        button:hover {
            background: #45a049;
        }

        a {
            color: #4CAF50;
            text-decoration: none;
        }
    </style>
</head>

<body class="auth-body">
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

    <?php
    if (isset($_POST['login'])) {
        $username = $_POST['username'];
        $password  = md5($_POST['password']);

        $data = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$username' and password='$password' ");
        $cek  = mysqli_num_rows($data);
        if ($cek > 0) {
            $_SESSION['users'] = mysqli_fetch_array($data);
            $_SESSION['status'] = "success";
            $_SESSION['message'] = "Selamat Datang di Perpustakaan Digital";
            header('location: index.php');
        } else {
            $_SESSION['status'] = "error";
            $_SESSION['message'] = "Login Gagal, Username atau Password Salah";
            header('location: login_user.php');
        }
    }

    ?>
    <?php
    if (isset($_POST['register'])) {
        $username = mysqli_real_escape_string($koneksi, $_POST['username']);
        $password = md5($_POST['password']);
        $email = mysqli_real_escape_string($koneksi, $_POST['email']);
        $notelp = mysqli_real_escape_string($koneksi, $_POST['notelp']);
        $namalengkap = mysqli_real_escape_string($koneksi, $_POST['namalengkap']);
        $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);
        $level = 'peminjam';

        $query = "INSERT INTO users (username, password, email, notelp, namalengkap, alamat, level) 
                  VALUES ('$username', '$password', '$email','$notelp', '$namalengkap', '$alamat', '$level')";

        if (mysqli_query($koneksi, $query)) {
            $_SESSION['status'] = "success";
            $_SESSION['message'] = "Akun Peminjam berhasil diregistrasi!";
            header("location:login_user.php");
            exit();
        } else {
            $_SESSION['status'] = "error";
            $_SESSION['message'] = "Gagal registrasi: " . mysqli_error($koneksi);
            header("location:register_user.php");
            exit();
        }
    }
    ?>
    <div class="auth-container">
        <h2>Register Users</h2>
        <form method="POST" action="">
            <div class="input-group">
                <label>Username</label>
                <input type="text" name="username" required>
            </div>
            <div class="input-group">
                <label>Password</label>
                <div class="password-container">
                    <input type="password" name="password" id="password" required>
                    <span class="password-toggle" id="togglePassword">
                        <i class="fas fa-eye"></i>
                    </span>
                </div>
            </div>
            <div class="input-group">
                <label>Email</label>
                <input type="email" name="email" required>
            </div>
            <div class="input-group">
                <label>No Telp</label>
                <input type="no_telp" name="notelp" required>
            </div>

            <div class="input-group">
                <label>Nama Lengkap</label>
                <input type="text" name="namalengkap" required>
            </div>
            <div class="input-group">
                <label>Alamat</label>
                <input type="text" name="alamat" required>
            </div>
            <input type="hidden" name="level" value="peminjam">
            <button type="submit" name="register">Daftar</button>
        </form>
        <p>Sudah punya akun? <a href="login_user.php">Login Peminjam</a></p>
    </div>

    <script>
        const togglePassword = document.getElementById('togglePassword');
        const password = document.getElementById('password');

        togglePassword.addEventListener('click', function() {
            const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
            password.setAttribute('type', type);
            this.innerHTML = type === 'password' ? '<i class="fas fa-eye"></i>' : '<i class="fas fa-eye-slash"></i>';
        });
    </script>


</body>

</html>