<?php 
if(!isset($_SESSION)) session_start(); 
?>

<nav class="navbar">
    <div class="logo">🎬 MOVIEDB</div>
    <div class="nav-links">
        <a href="index.php">Home</a>
        <?php if(isset($_SESSION['admin_id'])): ?>
            <a href="add_movie.php" class="btn-add">Add Movie</a>
            <a href="logout.php">Logout</a>
        <?php else: ?>
            <a href="login.php">Admin Login</a>
        <?php endif; ?>
    </div>
</nav>
