<?php
require 'C:\xampp\htdocs\fitness_tracker\includes\database.php';
$conn = getDbConnection();
if (!$conn) { exit("no_conn\n"); }
$hash = password_hash('password', PASSWORD_DEFAULT);
$stmt = $conn->prepare('UPDATE users SET password = ? WHERE email = ?');
$stmt->bind_param('ss', $hash, 'admin@example.com');
if (!$stmt->execute()) { exit("update_failed\n"); }
$stmt->close();
$conn->close();
echo $hash, PHP_EOL;
?>
