<?php
require_once __DIR__ . '/../config.php';
$result = mysqli_query($conn, "SELECT id, username, role, full_name FROM admins ORDER BY id");
if (!$result) { echo "Query error: " . mysqli_error($conn) . "\n"; exit(1); }
while ($row = mysqli_fetch_assoc($result)) {
    echo implode(" | ", [$row['id'], $row['username'], $row['role'], $row['full_name']]) . "\n";
}
?>