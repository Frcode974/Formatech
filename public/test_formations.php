<?php
$pdo = require __DIR__ . '/../config/db.php';
require __DIR__ . '/../src/Repository/FormationRepository.php';
$repo = new FormationRepository($pdo);
$formations =$repo->findAll();
echo "<h1>Test fromations</h1>";
echo "<p>Nombre de formations : " . count($formations) . "</p>";
