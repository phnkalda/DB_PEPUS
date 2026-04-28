<?php
include "koneksi.php";

// Start the session if it hasn't been started yet
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['users'])) {
    header('location: login.php');
    exit();
}

$query = isset($_GET['query']) ? $_GET['query'] : '';

// Sanitize the input to prevent SQL injection
$query = mysqli_real_escape_string($koneksi, $query);

// Perform the search query
$searchResults = mysqli_query($koneksi, "SELECT * FROM buku WHERE judul LIKE '%$query%' OR penulis LIKE '%$query%'");

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="css/style.css" />
    <title>Search Results</title>
</head>
<body>
    <h2>Search Results for "<?php echo htmlspecialchars($query); ?>"</h2>
    <div class="search-results">
        <?php
        if (mysqli_num_rows($searchResults) > 0) {
            while ($row = mysqli_fetch_assoc($searchResults)) {
                echo '<div class="result-item">';
                echo '<h3>' . htmlspecialchars($row['judul']) . '</h3>';
                echo '<p>Penulis: ' . htmlspecialchars($row['penulis']) . '</p>';
                
                if (isset($row['deskripsi'])) {
                    echo '<p>' . htmlspecialchars($row['deskripsi']) . '</p>'; 
                } else {
                    echo '<p>Deskripsi tidak tersedia.</p>';
                }
                
                echo '</div>';
            }
        } else {
            echo '<p>No results found.</p>';
        }
        ?>
    </div>
    <a href="index.php">Back to Dashboard</a>
</body>
</html>
