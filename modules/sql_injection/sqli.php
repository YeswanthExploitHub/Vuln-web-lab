<?php
include '../../config/config.php';
include '../../includes/auth.php';
include '../../includes/header.php';
include '../../includes/navbar.php';


ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$level = $_SESSION['security_level'];
$id = $_GET['id'] ?? '';

echo "<div class='container'>";
echo "<h2>SQL Injection Result</h2>";
echo "<p><strong>Security Level:</strong> " . strtoupper($level) . "</p>";

if (!$conn) {
    die("Database connection failed");
}


/* =====================
   LOW SECURITY
   ===================== */
if ($level === 'low') {

    echo "<pre>";
    echo "RAW INPUT: ";
    var_dump($id);
    echo "</pre>";

    $query = "SELECT * FROM users WHERE id = $id";

    echo "<pre>";
    echo "QUERY: $query";
    echo "</pre>";

    $result = mysqli_query($conn, $query);

    if (!$result) {
        die("SQL ERROR: " . mysqli_error($conn));
    }
}


/* =====================
   MEDIUM SECURITY
   ===================== */
elseif ($level === 'medium') {

    $id = mysqli_real_escape_string($conn, $id);
    $query = "SELECT * FROM users WHERE id = $id";
    $result = mysqli_query($conn, $query);
}

/* =====================
   HIGH SECURITY
   ===================== */
elseif ($level === 'high') {

    if (!is_numeric($id)) {
        die("<p style='color:red;'>Invalid input</p>");
    }

    $query = "SELECT * FROM users WHERE id = $id";
    $result = mysqli_query($conn, $query);
}

/* =====================
   IMPOSSIBLE SECURITY
   ===================== */
else {

    $stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
}

/* =====================
   OUTPUT RESULTS
   ===================== */
if ($result && mysqli_num_rows($result) > 0) {
    echo "<table border='1' cellpadding='8'>";
    echo "<tr><th>ID</th><th>Username</th><th>Role</th></tr>";

    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>";
        echo "<td>{$row['id']}</td>";
        echo "<td>{$row['username']}</td>";
        echo "<td>{$row['role']}</td>";
        echo "</tr>";
    }

    echo "</table>";
} else {
    echo "<p>No results found</p>";
}

echo "<br><a href='index.php'>Back</a>";
echo "</div>";

include '../../includes/footer.php';
