<?php
class FormationRepository
{
    private PDO $pdo;
    public function __construct(PDO $pdo)
    {$this->pdo = $pdo;}
    public function findAll(): array
    {$sql = "SELECT * FROM formations ORDER BY nom ASC";
    $stmt = $this->pdo->query($sql);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);}
}