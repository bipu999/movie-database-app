<?php
require 'includes/db.php';

// Check if a movie ID is passed in URL
if (!isset($_GET['id'])) {
    die("Movie not found!");
}

$id = $_GET['id'];

// Fetch movie from database
$stmt = $conn->prepare("SELECT * FROM movies WHERE id = :id");
$stmt->execute([':id' => $id]);
$movie = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$movie) {
    die("Movie not found!");
}
?>

<?php include 'includes/header.php'; ?>
<link rel="stylesheet" href="includes/style.css">


<!DOCTYPE html>
<html>
<head>
    <title><?= htmlspecialchars($movie['title']) ?></title>
</head>
<body>
    <link rel="stylesheet" href="includes/style.css">
>


<h2><?= htmlspecialchars($movie['title']) ?></h2>

<img src="posters/<?= $movie['poster'] ?>" alt="<?= htmlspecialchars($movie['title']) ?>" width="300"><br><br>

<p><strong>Genre:</strong> <?= htmlspecialchars($movie['genre']) ?></p>
<p><strong>Year:</strong> <?= $movie['year'] ?></p>
<p><strong>Rating:</strong> <?= $movie['rating'] ?>/10</p>
<p><strong>Description:</strong> <?= htmlspecialchars($movie['description']) ?></p>

<a href="index.php">Back to Movies</a>

</body>
</html>
<?php include 'includes/footer.php'; ?>
