<?php

$pdo = require __DIR__ . "/../config/db.php";

$stmt = $pdo->query("SELECT 1");
$result = $stmt->fetchColumn();

echo "DB OK: " . $result;