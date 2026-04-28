<?php
include "koneksi.php";
if (isset($_SESSION['users'])) {
  header('location: index.php');
  exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Login - Perpustakaan</title>
  <link rel="stylesheet" href="css/style.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" />
  <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet" />
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <style>
    .password-container {
      position: relative;
    }

    .password-container input {
      padding-right: 30px;
      /* Space for the eye icon */
    }

    .password-container .toggle-password {
      position: absolute;
      right: 10px;
      top: 50%;
      transform: translateY(-50%);
      cursor: pointer;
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
      $_SESSION['message'] = "Selamat Datang di Perpustakaan Digital, Login Berhasil";
      header('location: index.php');
    } else {
      $_SESSION['status'] = "error";
      $_SESSION['message'] = "Login Gagal, Username atau Password Salah";
      header('location: login_admin.php');
    }
  }

  ?>
  <div class="auth-container">
    <h2>Login Admin - Perpustakaan Digital</h2>
    <form id="loginForm" method="post">
      <label for="loginUsername">Username</label>
      <input type="text" id="loginUsername" name="username" required />
      <label for="loginPassword">Password</label>
      <div class="password-container">
        <input type="password" id="loginPassword" name="password" required />
        <i class="fas fa-eye toggle-password" id="togglePassword"></i>
      </div>
      <div class="error-message" id="loginError"></div>
      <button type="submit" name="login" value="login">Login</button>
    </form>
    <div class="switch-auth">
      Don't have an account? <a href="register_admin.php">Register here</a>
    </div>
  </div>
  <script src="js/merged.js"></script>
  <script>
    const togglePassword = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('loginPassword');

    togglePassword.addEventListener('click', function() {
      // Toggle the type attribute
      const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
      passwordInput.setAttribute('type', type);
      // Toggle the eye slash icon
      this.classList.toggle('fa-eye-slash');
    });
  </script>
</body>

</html>