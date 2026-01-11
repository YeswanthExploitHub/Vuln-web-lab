<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/database.php';

$schemaFile = __DIR__ . '/database/schema.sql';
$seedFile   = __DIR__ . '/database/seed.sql';

// Load SQL files
$schemaSQL = file_get_contents($schemaFile);
$seedSQL   = file_get_contents($seedFile);

// Execute schema
if ($mysqli->multi_query($schemaSQL)) {
    while ($mysqli->next_result()) {}
    echo "Database schema created successfully.<br>";
} else {
    die("Schema error: " . $mysqli->error);
}

// Execute seed data
if ($mysqli->multi_query($seedSQL)) {
    while ($mysqli->next_result()) {}
    echo "Seed data inserted successfully.<br>";
} else {
    die("Seed error: " . $mysqli->error);
}

echo "<br>Setup completed.";
?>
<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>

<h1>Dashboard</h1>
<p>Welcome to Vuln Web Lab</p>

<?php include 'includes/footer.php'; ?>
