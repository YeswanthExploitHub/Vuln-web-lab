<?php
$conn = mysqli_connect(
    "localhost",
    "root",
    "",          // password (empty for XAMPP by default)
    "vuln_lab",
    3307         // <-- IMPORTANT
);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>
