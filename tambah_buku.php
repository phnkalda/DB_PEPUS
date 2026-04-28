<?php
session_start();
// Hapus semua session
session_unset();
session_destroy();

$_SESSION['logout_message'] = "Anda telah berhasil logout."; // Simpan pesan di session
header('location:t_awal.php');
exit();
