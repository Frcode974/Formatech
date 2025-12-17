<?php
class ModuleRepository
{
    private PDO $pdo;
    public function __construct(PDO $pdo)
    {$this->pdo = $pdo;}
    public function findAll(): array
    {$sql = "SELECT * FROM modules ORDER BY nom ASC";
    $stmt = $this->pdo->query($sql);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);}
}