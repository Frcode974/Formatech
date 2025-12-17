<?php
$pdo = require __DIR__ . '/../config/db.php';
require __DIR__ . '/../src/Repository/ModuleRepository.php';

$repo = new ModuleRepository($pdo);
$modules = $repo->findAll();

echo "<h1>Test modules</h1>";
echo "<p>Nombre de modules : " . count($modules) . "</p>";