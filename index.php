<?php
include 'includes/header.php';
include 'includes/auth.php';
include 'config/config.php';
include 'includes/navbar.php';
?>

<div class="container">
    <h1>Dashboard</h1>

    <p>
        <strong>Logged in as:</strong>
        <?php echo htmlspecialchars($_SESSION['user']); ?>
    </p>

    <p>
        <strong>Security Level:</strong>
        <?php echo strtoupper($_SESSION['security_level']); ?>
    </p>

    <hr>

    <h3>Set Security Level</h3>

    <form method="POST" action="set_security.php">
        <select name="level">
            <?php
            $levels = ['low', 'medium', 'high', 'impossible'];
            foreach ($levels as $lvl) {
                $selected = ($_SESSION['security_level'] === $lvl) ? 'selected' : '';
                echo "<option value='$lvl' $selected>$lvl</option>";
            }
            ?>
        </select>
        <button type="submit">Update</button>
    </form>

    <hr>

    <h2>Vulnerability Modules</h2>

    <ul class="modules">
        <li><a href="modules/sql_injection/index.php">SQL Injection</a></li>
        <li><a href="#">Cross-Site Scripting (XSS)</a></li>
        <li><a href="#">Command Injection</a></li>
        <li><a href="#">File Upload</a></li>
        <li><a href="#">CSRF</a></li>
        <li><a href="#">Brute Force</a></li>
    </ul>
</div>

<?php include 'includes/footer.php'; ?>
