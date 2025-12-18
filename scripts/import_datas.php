<?php
// scripts/import_datas.php

$pdo = require __DIR__ . '/../config/db.php';

// ⚠️ adapte si ton datas.php n'est pas à la racine :
require __DIR__ . '/../datas.php';

// Vérifs minimales (pour éviter un import “vide”)
if (!isset($formations, $modules)) {
    die("datas.php ne contient pas \$formations et \$modules\n");
}

$pdo->beginTransaction();

try {
    // --- FORMATIONS ---
    $selectFormation = $pdo->prepare("SELECT id FROM formations WHERE abreviation = :ab LIMIT 1");
    $insertFormation = $pdo->prepare("
        INSERT INTO formations (nom, abreviation, duree_mois, niveau_rncp, is_public)
        VALUES (:nom, :ab, :duree_mois, :niveau_rncp, :is_public)
    ");

    $formationIdByAb = [];

    foreach ($formations as $f) {
        $nom = trim($f['nom']);
        $ab  = trim($f['abreviation']);
        $dureeMois = (int)$f['duree'];
        $niveau = (string)$f['niveau'];

        // Déjà en mémoire ?
        if (isset($formationIdByAb[$ab])) continue;

        // Déjà en base ?
        $selectFormation->execute(['ab' => $ab]);
        $id = $selectFormation->fetchColumn();

        if (!$id) {
            $insertFormation->execute([
                'nom' => $nom,
                'ab' => $ab,
                'duree_mois' => $dureeMois,
                'niveau_rncp' => $niveau,
                'is_public' => 0, // tu peux mettre 1 si tu veux tout publier
            ]);
            $id = (int)$pdo->lastInsertId();
        } else {
            $id = (int)$id;
        }

        $formationIdByAb[$ab] = $id;
    }

    // --- MODULES ---
    $selectModule = $pdo->prepare("SELECT id FROM modules WHERE nom = :nom LIMIT 1");
    $insertModule = $pdo->prepare("
        INSERT INTO modules (nom, duree_heures)
        VALUES (:nom, :duree_heures)
    ");

    $moduleIdByNom = [];

    foreach ($modules as $m) {
        $nom = trim($m['nom']);
        $dureeHeures = (int)$m['duree'];

        if (isset($moduleIdByNom[$nom])) continue;

        $selectModule->execute(['nom' => $nom]);
        $id = $selectModule->fetchColumn();

        if (!$id) {
            $insertModule->execute([
                'nom' => $nom,
                'duree_heures' => $dureeHeures,
            ]);
            $id = (int)$pdo->lastInsertId();
        } else {
            $id = (int)$id;
        }

        $moduleIdByNom[$nom] = $id;
    }

    // --- ASSOCIATION formation_module ---
    $existsLink = $pdo->prepare("
        SELECT 1 FROM formation_module
        WHERE formation_id = :fid AND module_id = :mid
        LIMIT 1
    ");

    $insertLink = $pdo->prepare("
        INSERT INTO formation_module (formation_id, module_id)
        VALUES (:fid, :mid)
    ");

    $linksCreated = 0;

    foreach ($modules as $m) {
        $moduleNom = trim($m['nom']);
        $formationAb = trim($m['formation']); // abréviation de la formation dans datas.php

        if (!isset($formationIdByAb[$formationAb])) {
            throw new Exception("Formation inconnue pour abréviation: " . $formationAb);
        }
        if (!isset($moduleIdByNom[$moduleNom])) {
            throw new Exception("Module inconnu: " . $moduleNom);
        }

        $fid = (int)$formationIdByAb[$formationAb];
        $mid = (int)$moduleIdByNom[$moduleNom];

        $existsLink->execute(['fid' => $fid, 'mid' => $mid]);
        $already = $existsLink->fetchColumn();

        if (!$already) {
            $insertLink->execute(['fid' => $fid, 'mid' => $mid]);
            $linksCreated++;
        }
    }

    // --- SALLES (optionnel : seulement si la table existe) ---
    if (isset($salles)) {
        $checkSalles = $pdo->query("SHOW TABLES LIKE 'salles'")->fetchColumn();
        if ($checkSalles) {
            $selectSalle = $pdo->prepare("SELECT id FROM salles WHERE nom = :nom AND batiment = :bat LIMIT 1");
            $insertSalle = $pdo->prepare("INSERT INTO salles (nom, capacite, batiment) VALUES (:nom, :cap, :bat)");

            foreach ($salles as $s) {
                $nom = trim($s['nom']);
                $bat = trim($s['batiment']);
                $cap = (int)$s['capacite'];

                $selectSalle->execute(['nom' => $nom, 'bat' => $bat]);
                $id = $selectSalle->fetchColumn();

                if (!$id) {
                    $insertSalle->execute(['nom' => $nom, 'cap' => $cap, 'bat' => $bat]);
                }
            }
        }
    }

    $pdo->commit();

    echo "Import terminé ✅\n";
    echo "- Formations importées/assurées : " . count($formationIdByAb) . "\n";
    echo "- Modules importés/assurés : " . count($moduleIdByNom) . "\n";
    echo "- Associations créées : " . $linksCreated . "\n";

} catch (Throwable $e) {
    $pdo->rollBack();
    echo "Import annulé ❌ : " . $e->getMessage() . "\n";
    exit(1);
}