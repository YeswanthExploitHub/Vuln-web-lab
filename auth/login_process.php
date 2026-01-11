<?php
include '../config/config.php';

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

// (Your DB check logic here – weak on purpose)

$_SESSION['user'] = $username;

// Default security level
if (!isset($_SESSION['security_level'])) {
    $_SESSION['security_level'] = 'low';
}

// Redirect to dashboard
header("Location: /vuln-web-lab/index.php");
exit;
