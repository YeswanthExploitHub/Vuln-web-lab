<?php
if (!defined('APP_INIT')) {
    die('Direct access not allowed');
}

$mysqli = new mysqli(
    DB_HOST,
    DB_USER,
    DB_PASS,
    DB_NAME,
    DB_PORT
);

if ($mysqli->connect_error) {
    die('Database connection failed: ' . $mysqli->connect_error);
}
