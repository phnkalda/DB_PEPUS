// JavaScript untuk menampilkan/menyembunyikan hasil pencarian
document.addEventListener('DOMContentLoaded', function() {
    const searchResults = document.getElementById('searchResults');
    const searchInput = document.querySelector('input[name="search_kategori"]');
    const closeButton = document.getElementById('closeSearchResults');
    const searchForm = document.querySelector('.search-form');

    // Fungsi untuk menampilkan hasil pencarian
    function showSearchResults() {
      if (searchResults) {
        searchResults.style.display = 'flex'; // Menggunakan flex untuk centering
      }
    }

    // Fungsi untuk menyembunyikan hasil pencarian
    function hideSearchResults() {
      if (searchResults) {
        searchResults.style.display = 'none';
      }
    }

    // Tampilkan hasil pencarian jika ada parameter search_kategori di URL
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.has('search_kategori') && urlParams.get('search_kategori').length > 0) {
      showSearchResults();
    }

    // Event listener untuk tombol close
    if (closeButton) {
      closeButton.addEventListener('click', function() {
        hideSearchResults();
        // Hapus parameter search_kategori dari URL tanpa me-reload halaman
        const newUrl = new URL(window.location.href);
        newUrl.searchParams.delete('search_kategori');
        window.history.replaceState({}, document.title, newUrl.toString());
      });
    }

    // Sembunyikan hasil pencarian ketika klik di luar kotak hasil
    document.addEventListener('click', function(e) {
      if (searchResults && searchForm) {
        if (!searchResults.contains(e.target) && !searchForm.contains(e.target) && e.target !== searchInput) {
          hideSearchResults();
          // Hapus parameter search_kategori dari URL jika ditutup
          const newUrl = new URL(window.location.href);
          newUrl.searchParams.delete('search_kategori');
          window.history.replaceState({}, document.title, newUrl.toString());
        }
      }
    });

    // Mencegah penutupan saat mengklik di dalam kotak hasil pencarian
    if (searchResults) {
      searchResults.addEventListener('click', function(e) {
        e.stopPropagation();
      });
    }
  });