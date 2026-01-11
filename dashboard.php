<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit();
}
?>

<h1>Welcome, <?php echo $_SESSION['user']; ?></h1>

<p>This is the dashboard.</p>

<a href="auth/logout.php">Logout</a>
