<?php
include 'config/db.php';

if (!isset($_POST['level'])) {
    die("No security level received");
}

$level = $_POST['level'];

$query = "UPDATE security_level SET level='$level' WHERE id=1";

if (!mysqli_query($conn, $query)) {
    die("DB error: " . mysqli_error($conn));
}

header("Location: index.php");
exit;
