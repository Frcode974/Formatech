<?php

class FormationRepository
{
    private PDO $pdo;
    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }
    public function findAll(): array
    {
        $sql = "SELECT * FROM formations ORDER BY nom ASC";
    $stmt = $this->pdo->query($sql);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


public function create(array $data): int
{
    $sql = "INSERT INTO formations (nom, abreviation, duree_mois, niveau_rncp, is_public)
            VALUES (:nom, :abreviation, :duree_mois, :niveau_rncp, :is_public)";

    $stmt = $this->pdo->prepare($sql);

    $stmt->execute([
        'nom' => trim($data['nom'] ?? ''),
        'abreviation' => trim($data['abreviation'] ?? ''),
        'duree_mois' => (int)($data['duree_mois'] ?? 0),
        'niveau_rncp' => (string)($data['niveau_rncp'] ?? ''),
        'is_public' => isset($data['is_public']) ? 1 : 0,
    ]);

    return (int)$this->pdo->lastInsertId();
}

public function delete(int $id): void
{
    $sql = "DELETE FROM formations WHERE id = :id";
    $stmt = $this->pdo->prepare($sql);
    $stmt->execute(['id' => $id]);
}
}
  