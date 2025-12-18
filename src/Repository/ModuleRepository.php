<?php
class ModuleRepository
{
    private PDO $pdo;
    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }
    public function findAll(): array
    {
        $sql = "SELECT * FROM modules ORDER BY nom ASC";
    $stmt = $this->pdo->query($sql);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

public function create(array $data): int
    {
    $sql = "INSERT INTO modules (nom, duree_heures)
            VALUES (:nom, :duree_heures)";

    $stmt = $this->pdo->prepare($sql);

    $stmt->execute([
        'nom' => trim($data['nom'] ?? ''),
        'duree_heures' => (int)($data['duree_heures'] ?? 0),
    ]);

    return (int)$this->pdo->lastInsertId();
    }

public function delete(int $id): void
{
    $sql = "DELETE FROM modules WHERE id = :id";
    $stmt = $this->pdo->prepare($sql);
    $stmt->execute(['id' => $id]);
}
}