<?php
$require_login = true;
require 'includes/db.php';
require 'includes/auth.php';

if (!isset($_GET['id'])) die("Movie not found");

$id = (int)$_GET['id'];

// Fetch movie
$stmt = $conn->prepare("SELECT * FROM movies WHERE id=?");
$stmt->execute([$id]);
$movie = $stmt->fetch();

if (!$movie) die("Movie not found");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // CSRF validation
    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        die("CSRF validation failed!");
    }

    $title = $_POST['title'];
    $genre = $_POST['genre'];
    $year = $_POST['year'];
    $rating = $_POST['rating'];
    $description = $_POST['description'];
    $posterName = $movie['poster'];

    // Handle poster upload
    if (!empty($_FILES['poster']['name'])) {
        $newPoster = time() . "_" . $_FILES['poster']['name'];
        $target = "posters/" . $newPoster;

        if (move_uploaded_file($_FILES['poster']['tmp_name'], $target)) {
            if (file_exists("posters/" . $movie['poster'])) {
                unlink("posters/" . $movie['poster']);
            }
            $posterName = $newPoster;
        }
    }

    $stmt = $conn->prepare(
        "UPDATE movies SET title=?, genre=?, year=?, rating=?, description=?, poster=? WHERE id=?"
    );
    $stmt->execute([$title, $genre, $year, $rating, $description, $posterName, $id]);

    header("Location: index.php");
    exit();
}
?>

<?php include 'includes/header.php'; ?>

<h2>Edit Movie</h2>

<form method="POST" enctype="multipart/form-data">
    <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">

    Title:<br>
    <input type="text" name="title" value="<?= htmlspecialchars($movie['title']) ?>" required><br><br>

    Genre:<br>
    <input type="text" name="genre" value="<?= htmlspecialchars($movie['genre']) ?>" required><br><br>

    Year:<br>
    <input type="number" name="year" value="<?= (int)$movie['year'] ?>" required><br><br>

    Rating:<br>
    <input type="number" step="0.1" name="rating" value="<?= (float)$movie['rating'] ?>" required><br><br>

    Description:<br>
    <textarea name="description" rows="5" required><?= htmlspecialchars($movie['description']) ?></textarea><br><br>

    Current Poster:<br>
    <img src="posters/<?= htmlspecialchars($movie['poster']) ?>" width="120"><br><br>

    Change Poster:<br>
    <input type="file" name="poster"><br><br>

    <button type="submit">Update Movie</button>
</form>

<a href="index.php">⬅ Back to Movies</a>

<link rel="stylesheet" href="includes/style.css">

<?php include 'includes/footer.php'; ?>
