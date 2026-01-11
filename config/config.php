<?php include 'db.php';
// App initialization flag
define('APP_INIT', true);

// Error reporting (development only)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Load constants
require_once __DIR__ . '/constants.php';

if (!isset($_SESSION['security_level'])) {
    $_SESSION['security_level'] = 'low';
}

$result = mysqli_query($conn, "SELECT level FROM security_level WHERE id = 1");
if ($row = mysqli_fetch_assoc($result)) {
    $_SESSION['security_level'] = $row['level'];
}