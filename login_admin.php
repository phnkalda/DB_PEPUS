// Fungsi untuk menampilkan custom alert
function showCustomAlert(message) {
  // Buat elemen overlay jika belum ada
  let alertOverlay = document.getElementById("customAlertOverlay");
  if (!alertOverlay) {
    alertOverlay = document.createElement("div");
    alertOverlay.id = "customAlertOverlay";
    alertOverlay.className = "custom-alert-overlay";
    document.body.appendChild(alertOverlay);

    // Buat elemen alert box
    const alertBox = document.createElement("div");
    alertBox.className = "custom-alert-box";
    alertOverlay.appendChild(alertBox);

    // Buat elemen paragraf untuk pesan
    const alertMessage = document.createElement("p");
    alertMessage.id = "customAlertMessage";
    alertBox.appendChild(alertMessage);

    // Buat tombol OK
    const alertButton = document.createElement("button");
    alertButton.textContent = "OK";
    alertButton.onclick = hideCustomAlert; // Panggil fungsi hide saat diklik
    alertBox.appendChild(alertButton);
  }

  // Set pesan dan tampilkan alert
  document.getElementById("customAlertMessage").textContent = message;
  alertOverlay.classList.add("show");
}

// Fungsi untuk menyembunyikan custom alert
function hideCustomAlert() {
  const alertOverlay = document.getElementById("customAlertOverlay");
  if (alertOverlay) {
    alertOverlay.classList.remove("show");
  }
}

// Contoh penggunaan (opsional, bisa dihapus jika sudah diintegrasikan)
// document.addEventListener('DOMContentLoaded', () => {
//     // Contoh penggunaan untuk login/logout
//     const loginButton = document.getElementById('loginButton'); // Ganti dengan ID tombol login Anda
//     if (loginButton) {
//         loginButton.addEventListener('click', () => {
//             // Simulasi proses login
//             setTimeout(() => {
//                 showCustomAlert('Login berhasil! Selamat datang.');
//             }, 500);
//         });
//     }

//     const logoutButton = document.getElementById('logoutButton'); // Ganti dengan ID tombol logout Anda
//     if (logoutButton) {
//         logoutButton.addEventListener('click', () => {
//             // Simulasi proses logout
//             setTimeout(() => {
//                 showCustomAlert('Anda telah berhasil logout.');
//             }, 500);
//         });
//     }
// });
