<?php
require 'includes/db.php';
require 'includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Invalid request!");
}

// CSRF validation
if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
    die("CSRF validation failed!");
}

$id = (int)$_POST['id'];

// Fetch poster filename to delete
$stmt = $conn->prepare("SELECT poster FROM movies WHERE id = :id");
$stmt->execute([':id' => $id]);
$movie = $stmt->fetch();

if ($movie) {
    if (file_exists("posters/" . $movie['poster'])) {
        unlink("posters/" . $movie['poster']);
    }

    $stmt = $conn->prepare("DELETE FROM movies WHERE id = :id");
    $stmt->execute([':id' => $id]);
}

header("Location: index.php");
exit();
?>
