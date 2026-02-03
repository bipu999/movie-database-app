<?php
require 'includes/auth.php'; // session already started here
require 'includes/db.php';
?>

<?php include 'includes/header.php'; ?>
<link rel="stylesheet" href="includes/style.css">


<h1>Movie List</h1>

<!-- ---------------- Search Box ---------------- -->
<div class="search-wrapper">
    <h2>Search Movies</h2>

    <form onsubmit="return false;">
        <input type="text" id="search" placeholder="Type movie title...">
        
    </form>

    <div id="searchResult"></div>
</div>




<!-- ---------------- Movie Grid ---------------- -->
<div class="movie-grid" id="movieGrid">
    <?php
    // Fetch all movies from the database
    $stmt = $conn->query("SELECT * FROM movies ORDER BY id DESC");
    $movies = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($movies as $movie): ?>
        <div class="movie-card">
            <a href="movie_detail.php?id=<?= (int)$movie['id'] ?>">
                <img src="posters/<?= htmlspecialchars($movie['poster']) ?>" 
                     alt="<?= htmlspecialchars($movie['title']) ?>" width="150">
            </a>

            <div class="movie-info">
                <h3><?= htmlspecialchars($movie['title']) ?></h3>
                <p>
                    Genre: <?= htmlspecialchars($movie['genre']) ?><br>
                    Year: <?= (int)$movie['year'] ?><br>
                    Rating: <?= htmlspecialchars($movie['rating']) ?>/10<br>
                    Description:<?= htmlspecialchars(substr($movie['description'], 0, 100)) ?>
                    <?= strlen($movie['description']) > 100 ? '...' : '' ?>

                </p>

                <!-- Admin-only buttons -->
                <?php if(!empty($_SESSION['admin_id'])): ?>
                    <div class="admin-buttons">
                        <!-- UPDATE BUTTON -->
                        <form method="GET" action="update.php">
                            <input type="hidden" name="id" value="<?= (int)$movie['id'] ?>">
                            <button class="btn-update">Update</button>
                        </form>

                        <!-- DELETE BUTTON -->
                        <form method="POST" action="delete_movie.php"
                        onsubmit="return confirm('Are you sure you want to delete this movie?');">
                         <input type="hidden" name="id" value="<?= (int)$movie['id'] ?>">
                          <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                          <button class="btn-delete">Delete</button>
                      </form>

                    </div>
                <?php endif; ?>

            </div>
        </div>
    <?php endforeach; ?>
</div>

<!-- ---------------- AJAX Search Script ---------------- --><script>
function fetchMovies() {
    let query = document.getElementById("search").value.trim();
    let movieGrid = document.getElementById("movieGrid");
    let resultDiv = document.getElementById("searchResult");

    if (query === "") {
        resultDiv.innerHTML = "";
        movieGrid.style.display = "flex";
        return;
    }

    fetch("ajax_search.php?q=" + encodeURIComponent(query))
        .then(res => res.text())
        .then(data => {
            resultDiv.innerHTML = data;
            movieGrid.style.display = "none";
        });
}

// Live search only (no button needed)
document.getElementById("search").addEventListener("keyup", fetchMovies);
</script>
<?php include 'includes/footer.php'; ?>