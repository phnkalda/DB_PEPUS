<?php
// Ambil data peminjaman bulanan
$monthlyData = array_fill(0, 12, 0); // Inisialisasi array dengan 12 bulan
$months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
// Query untuk menghitung jumlah peminjaman per bulan
$query = mysqli_query($koneksi, "
    SELECT MONTH(tanggalpeminjaman) AS bulan, COUNT(*) AS total
    FROM peminjaman
    WHERE YEAR(tanggalpeminjaman) = YEAR(CURDATE())
    GROUP BY MONTH(tanggalpeminjaman)
    ORDER BY MONTH(tanggalpeminjaman);
");
while ($data = mysqli_fetch_assoc($query)) {
    $monthlyData[$data['bulan'] - 1] = $data['total']; // Simpan total peminjaman ke dalam array
}
?>
<div class="head-title">
    <div class="left">
        <h1>Dashboard</h1>
        <ul class="breadcrumb">
            <li>
                <a href="#">Dashboard</a>
            </li>
            <li><i class="bx bx-chevron-right"></i></li>
            <li>
                <a class="active" href="?page=home">Home</a>
            </li>
        </ul>
    </div>
</div>

<!-- Statistik Kartu -->
<ul class="box-info">
    <li>
        <i class="bx bxs-book"></i>
        <span class="text">
            <h3><?php echo mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM buku")); ?></h3>
            <p>Jumlah Buku</p>
        </span>
    </li>
    <li>
        <i class="bx bxs-shopping-bag-alt"></i>
        <span class="text">
            <h3><?php echo mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM kategoribuku")); ?></h3>
            <p>Jumlah Kategori</p>
        </span>
    </li>
    <li>
        <i class="bx bxs-user"></i>
        <span class="text">
            <h3><?php echo mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM peminjaman")); ?></h3>
            <p>Total Peminjam</p>
        </span>
    </li>
</ul>
<br><br><br><br>
<!-- Bagian Grafik -->
<div class="chart-container">
    <h2>Statistik Peminjaman</h2>
    <canvas id="loanChart" style="width:100%; height:400px;"></canvas>
</div>

<div class="table-data">
    <!-- Konten tabel yang ada di sini -->
</div>

<!-- Tambahkan Library Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Ambil data dari PHP (Anda perlu memodifikasi bagian ini)
    <?php
    // Contoh: Ambil data peminjaman bulanan
    $monthlyData = [];
    $months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    
    for ($i = 1; $i <= 12; $i++) {
        $query = mysqli_query($koneksi, 
            "SELECT COUNT(*) as total FROM peminjaman 
             WHERE MONTH(tanggalpeminjaman) = $i");
        $data = mysqli_fetch_assoc($query);
        $monthlyData[] = $data['total'];
    }
    ?>
    
    const ctx = document.getElementById('loanChart').getContext('2d');
    const chart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: <?php echo json_encode($months); ?>,
            datasets: [{
                label: 'Peminjaman per Bulan',
                data: <?php echo json_encode($monthlyData); ?>,
                backgroundColor: 'rgba(54, 162, 235, 0.2)',
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 2,
                tension: 0.4, // Ini membuat garis menjadi melengkung
                fill: true
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'top',
                },
                tooltip: {
                    mode: 'index',
                    intersect: false,
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    title: {
                        display: true,
                        text: 'Jumlah Peminjaman'
                    }
                },
                x: {
                    title: {
                        display: true,
                        text: 'Bulan'
                    }
                }
            }
        }
    });
});
</script>

<style>
.chart-container {
    background: #fff;
    border-radius: 10px;
    padding: 20px;
    margin-bottom: 20px;
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}
</style>
