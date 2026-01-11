<?php
include '../../includes/header.php';
include '../../includes/auth.php';
include '../../config/config.php';
include '../../includes/navbar.php';

$level = $_SESSION['security_level'];

?>

<div class="container">
    <h1>SQL Injection</h1>

    <p>
        <strong>Security Level:</strong>
        <?php echo strtoupper($_SESSION['security_level']); ?>
    </p>

    <form method="GET" action="/vuln-web-lab/modules/sql_injection/sqli.php">
        <label>Enter User ID:</label><br>
        <input type="text" name="id">
        <br><br>
        <button type="submit">Submit</button>
    </form>

    <hr>

    <p>
        Try inputs like:
        <code>1</code>,
        <code>1 OR 1=1</code>,
        <code>' OR '1'='1</code>
    </p>
</div>

<?php include '../../includes/footer.php'; ?>
