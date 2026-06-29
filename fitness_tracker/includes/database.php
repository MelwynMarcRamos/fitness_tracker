<?php
require_once __DIR__ . '/config.php';

function getDbConnection() {
    global $cfg;
    $conn = new mysqli($cfg['db_host'], $cfg['db_user'], $cfg['db_pass'], $cfg['db_name']);
    if ($conn->connect_error) {
        return null;
    }
    $conn->set_charset('utf8mb4');
    return $conn;
}

function dbInsert($table, $data) {
    $conn = getDbConnection();
    if (!$conn) {
        return false;
    }

    $columns = array_keys($data);
    $placeholders = array_fill(0, count($columns), '?');
    $sql = 'INSERT INTO ' . $table . ' (' . implode(', ', $columns) . ') VALUES (' . implode(', ', $placeholders) . ')';
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        $conn->close();
        return false;
    }

    $types = '';
    $values = [];
    foreach ($data as $value) {
        $types .= is_int($value) ? 'i' : 's';
        $values[] = $value;
    }

    $stmt->bind_param($types, ...$values);
    $ok = $stmt->execute();
    $stmt->close();
    $conn->close();
    return $ok;
}
?>
