<?php
require 'includes/db.php';

$q = trim($_GET['q'] ?? '');
if ($q === '') {
    echo '';
    exit();
}

$stmt = $conn->prepare("SELECT * FROM movies WHERE title LIKE ? OR genre LIKE ? ORDER BY id DESC");
$stmt->execute(["%$q%", "%$q%"]);
$movies = $stmt->fetchAll();

if (!$movies) {
    echo '<p style="color:red; font-weight:bold;">No movies found.</p>';
    exit();
}

echo '<div class="movie-grid">';
foreach ($movies as $movie) {
    echo '<div class="movie-card">';
    echo '<a href="movie_detail.php?id='. (int)$movie['id'] .'">';
    echo '<img src="posters/'. htmlspecialchars($movie['poster']) .'" width="150">';
    echo '</a>';
    echo '<h3>'. htmlspecialchars($movie['title']) .'</h3>';
    echo '<p>Genre: '. htmlspecialchars($movie['genre']) .'<br>';
    echo 'Year: '. (int)$movie['year'] .'<br>';
    echo 'Rating: '. htmlspecialchars($movie['rating']) .'/10<br>';
    echo '<a href="movie_detail.php?id='. (int)$movie['id'] .'">View</a>';
    echo '</p></div>';
}
echo '</div>';
?>
