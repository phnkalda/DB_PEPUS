@import url("https://fonts.googleapis.com/css2?family=Lato:wght@400;700&family=Poppins:wght@400;500;600;700&display=swap");

* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

a {
  text-decoration: none;
}

li {
  list-style: none;
}

:root {
  --poppins: "Poppins", sans-serif;
  --lato: "Lato", sans-serif;

  --light: #f9f9f9;
  --blue: #3c91e6;
  --light-blue: #cfe8ff;
  --grey: #eee;
  --dark-grey: #aaaaaa;
  --dark: #342e37;
  --red: #db504a;
  --yellow: #ffce26;
  --light-yellow: #fff2c6;
  --orange: #fd7238;
  --light-orange: #ffe0d3;
}

html {
  overflow-x: hidden;
}

body.dark {
  --light: #0c0c1e;
  --grey: #060714;
  --dark: #fbfbfb;
}

body {
  background: var(--grey);
  overflow-x: hidden;
}

/* Search Results Styling */
.search-results {
  position: fixed; /* Menggunakan fixed agar tetap di viewport */
  top: -20px;
  left: -20px;
  width: 100%; /* Lebar penuh layar */
  height: 100%; /* Tinggi penuh layar */
  background-color: rgba(0, 0, 0, 0.7); /* Latar belakang gelap transparan */
  display: flex; /* Menggunakan flexbox untuk centering */
  justify-content: center; /* Pusatkan secara horizontal */
  align-items: center; /* Pusatkan secara vertikal */
  z-index: 9999999; /* Pastikan di atas semua elemen lain */
  padding: 20px; /* Padding di sekitar konten */
  box-sizing: border-box; /* Pastikan padding tidak menambah ukuran total */
  overflow-y: auto; /* Aktifkan scroll jika konten melebihi tinggi */
}

.search-results-content {
  background-color: rgb(255, 255, 255); /* Latar belakang putih transparan untuk konten */
  border-radius: 10px;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
  max-width: 800px; /* Lebar maksimum kotak konten */
  width: 90%; /* Lebar responsif */
  max-height: 90vh; /* Tinggi maksimum responsif */
  overflow-y: auto; /* Scroll untuk konten di dalam kotak */
  padding: 20px;
  position: relative; /* Untuk tombol close */
}

.search-results-header {
  padding: 10px 0;
  font-weight: bold;
  font-size: 20px;
  border-bottom: 1px solid #ddd;
  margin-bottom: 15px;
  color: var(--dark);
  text-align: center;
}

.search-result-item {
  padding: 10px 0;
  border-bottom: 1px solid #eee;
  transition: background-color 0.3s ease;
  color: var(--dark);
  display: block;
  text-decoration: none;
}

.search-result-item:last-child {
  border-bottom: none;
}

.search-result-item:hover {
  background-color: #f5f5f5;
}

.search-result-item .result-title {
  font-weight: 600;
  font-size: 16px;
  margin-bottom: 5px;
}

.search-result-item .result-meta {
  font-size: 13px;
  color: var(--dark-grey);
}

.search-result-item .book-list {
  margin-top: 10px;
  padding-left: 20px;
  list-style: disc;
}

.search-result-item .book-list li {
  font-size: 13px;
  color: var(--dark);
  margin-bottom: 5px;
}

.close-search-results {
  position: absolute;
  top: 10px;
  right: 14px;
  font-size: 24px;
  cursor: pointer;
  color: var(--dark);
}

.close-search-results:hover {
  color: var(--red);
}

/* Media queries for responsiveness */
@media screen and (max-width: 768px) {
  .search-results-content {
    width: 95%;
  }
}

@media screen and (max-width: 576px) {
  .search-results-content {
    width: 100%;
    border-radius: 0;
    max-height: 100vh;
  }
  .search-results {
    padding: 0;
  }
}
