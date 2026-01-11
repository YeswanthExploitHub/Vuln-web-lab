<?php
include 'includes/header.php';
include 'includes/navbar.php';
?>

<div class="container">
    <h1>Login</h1>

    <form method="POST" action="auth/login_process.php">
        <label>Username</label><br>
        <input type="text" name="username"><br><br>

        <label>Password</label><br>
        <input type="password" name="password"><br><br>

        <button type="submit">Login</button>
    </form>
</div>

<?php include 'includes/footer.php'; ?>
