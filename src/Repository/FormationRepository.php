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

public function findById(int $id): ?array
    {
    $sql = "SELECT * FROM formations WHERE id = :id";
    $stmt = $this->pdo->prepare($sql);
    $stmt->execute(['id' => $id]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    return $row ?: null;
    } 

public function getModules(int $formationId): array
    {
    $sql = "SELECT m.*
            FROM modules m
            JOIN formation_module fm ON fm.module_id = m.id
            WHERE fm.formation_id = :fid
            ORDER BY m.nom ASC";
    $stmt = $this->pdo->prepare($sql);
    $stmt->execute(['fid' => $formationId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } 
    
public function addModule(int $formationId, int $moduleId): void
    {
    $sql = "INSERT INTO formation_module (formation_id, module_id)
            VALUES (:fid, :mid)";
    $stmt = $this->pdo->prepare($sql);
    $stmt->execute(['fid' => $formationId, 'mid' => $moduleId]);
    } 
    
public function removeModule(int $formationId, int $moduleId): void
    {
    $sql = "DELETE FROM formation_module
            WHERE formation_id = :fid AND module_id = :mid";
    $stmt = $this->pdo->prepare($sql);
    $stmt->execute(['fid' => $formationId, 'mid' => $moduleId]);
    }

public function update(int $id, array $data): void
    {
    $sql = "UPDATE formations
            SET nom = :nom,
                abreviation = :abreviation,
                duree_mois = :duree_mois,
                niveau_rncp = :niveau_rncp,
                is_public = :is_public
            WHERE id = :id";

    $stmt = $this->pdo->prepare($sql);

    $stmt->execute([
        'id' => $id,
        'nom' => trim($data['nom'] ?? ''),
        'abreviation' => trim($data['abreviation'] ?? ''),
        'duree_mois' => (int)($data['duree_mois'] ?? 0),
        'niveau_rncp' => (string)($data['niveau_rncp'] ?? ''),
        'is_public' => isset($data['is_public']) ? 1 : 0,
    ]);
    }

public function hasModule(int $formationId, int $moduleId): bool
    {
    $sql = "SELECT 1 FROM formation_module
            WHERE formation_id = :fid AND module_id = :mid
            LIMIT 1";
    $stmt = $this->pdo->prepare($sql);
    $stmt->execute(['fid' => $formationId, 'mid' => $moduleId]);
    return (bool)$stmt->fetchColumn();
    }
}
  