<?php
// Auth guard – protect pages

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user'])) {
    header("Location: /vuln-web-lab/login.php");
    exit;
}
