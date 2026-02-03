<?php
require 'includes/db.php';
require 'includes/auth.php';

$error = ""; // Initialize the error variable

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // CSRF check
    if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')) {
        die("CSRF validation failed!");
    }

    try {
        // Existing validations
        if (empty($_POST['title']) || empty($_POST['genre']) || empty($_POST['year']) || empty($_POST['rating']) || empty($_POST['description'])) {
            throw new InvalidArgumentException("All fields are required!");
        } 

        $title = $_POST['title'];
        $genre = $_POST['genre'];
        $year = $_POST['year'];
        $rating = $_POST['rating'];
        $description = $_POST['description'];

        if (!is_numeric($year) || $year < 1800 || $year > date("Y")) {
            throw new InvalidArgumentException("Enter a valid year between 1800 and " . date("Y"));
        } 
        elseif (!is_numeric($rating) || $rating < 0 || $rating > 10) {
            throw new InvalidArgumentException("Rating must be between 0 and 10.");
        }

        // Poster upload
        $poster = $_FILES['poster']['name'];
        $target = "posters/" . basename($poster);

        if (move_uploaded_file($_FILES['poster']['tmp_name'], $target)) {
            $stmt = $conn->prepare(
                "INSERT INTO movies (title, genre, year, rating, poster, description) 
                 VALUES (:t, :g, :y, :r, :p, :d)"
            );

            $stmt->execute([
                ':t' => $title,
                ':g' => $genre,
                ':y' => $year,
                ':r' => $rating,
                ':p' => $poster,
                ':d' => $description
            ]);

            header("Location: index.php");
            exit();
        } else {
            throw new InvalidArgumentException("Failed to upload poster.");
        }

    } catch (InvalidArgumentException $e) {
        $error = $e->getMessage();
    }
}
?>
<?php include 'includes/header.php'; ?>
<link rel="stylesheet" href="includes/style.css">


<!DOCTYPE html>
<html>
<head>
    <title>Add Movie</title>
</head>
<body>

<h2>Add Movie</h2>

<?php if ($error != ""): ?>
    <p style="color:red"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data">
    <label>Title:</label><br>
    <input type="text" name="title" required><br><br>

    <label>Genre:</label><br>
    <input type="text" name="genre" required><br><br>

    <label>Year:</label><br>
    <input type="number" name="year" min="1800" max="<?= date("Y") ?>" required><br><br>

    <label>Rating (0-10):</label><br>
    <input type="number" name="rating" step="0.1" min="0" max="10" required><br><br>

    <label>Short Description:</label><br>
    <textarea name="description" rows="4" cols="50" maxlength="500" placeholder="Write a short description..." required></textarea><br><br>

    <label>Poster:</label><br>
    <input type="file" name="poster" accept="image/*" required><br><br>

    <button type="submit">Add Movie</button>
    <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">

</form>

</body>
</html>
<?php include 'includes/footer.php'; ?>
