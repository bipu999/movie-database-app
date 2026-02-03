<?php
require 'includes/auth.php';
require 'includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // CHANGED: users ➜ admin
    $stmt = $conn->prepare("SELECT * FROM admin WHERE email = ?");
    $stmt->execute([$_POST['email']]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    // CHANGED: password ➜ password_hash
    if ($user && password_verify($_POST['password'], $user['password_hash'])) {

        session_regenerate_id(true);

        //  CHANGED: user_id ➜ admin_id
        $_SESSION['admin_id'] = $user['id'];

        header("Location: index.php");
        exit;
    } else {
        $error = "Invalid login";
    }
}
?>


<?php include 'includes/header.php'; ?>
<link rel="stylesheet" href="includes/style.css">


<form method="post">
    Email: <input type="email" name="email" required><br>
    Password: <input type="password" name="password" required><br>
    <button>Login</button>
    <p style="color:red;"><?= htmlspecialchars($error ?? '') ?></p>
</form>
<?php include 'includes/footer.php'; ?>