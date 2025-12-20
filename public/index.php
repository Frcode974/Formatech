<?php 
$route = isset($_GET['route']) ? $_GET['route'] : 'formations';
function h($s) {return htmlspecialchars($s,ENT_QUOTES, 'UTF-8');}
?>

<!doctype html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <title>Formatech Futur</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <header>
        <img src="assets/logo.png" alt="FormaTech Futur" class="logo">
        <a href="?route=formations">Formations</a> |
        <a href="?route=modules">Modules</a>
</header>

<hr>

<?php 
switch ($route) 
{

  case 'formations':
    $pdo = require __DIR__ . '/../config/db.php';
    require __DIR__ . '/../src/Repository/FormationRepository.php';

    $repo = new FormationRepository($pdo);
    $formations = $repo->findAll();

    echo '<h1>Liste des formations</h1>';
    echo '<p><a href="?route=formation-create">+ Créer une formation</a></p>';
    echo '<p>Nombre de formations : ' . count($formations) . '</p>';

    if (count($formations) === 0) {
        echo '<p>Aucune formation pour le moment.</p>';
        break;
    }

    echo '<table border="1" cellpadding="6" cellspacing="0">';
    echo '<thead><tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Abréviation</th>
            <th>Durée (mois)</th>
            <th>Niveau RNCP</th>
            <th>Public</th>
            <th>Actions</th>
          </tr></thead><tbody>';

    foreach ($formations as $f) {
        echo '<tr>';
        echo '<td>' . h($f['id'] ?? '') . '</td>';
        echo '<td>' . h($f['nom'] ?? '') . '</td>';
        echo '<td>' . h($f['abreviation'] ?? '') . '</td>';
        echo '<td>' . h($f['duree_mois'] ?? '') . '</td>';
        echo '<td>' . h($f['niveau_rncp'] ?? '') . '</td>';
        echo '<td>' . ((int)($f['is_public'] ?? 0) === 1 ? 'Oui' : 'Non') . '</td>';

        echo '<td>';
        echo '<a href="?route=formation-show&id=' . h($f['id']) . '">Détails</a> | ';
        echo '<a href="?route=formation-delete&id=' . h($f['id']) . '" onclick="return confirm(\'Supprimer cette formation ?\');">Supprimer</a>';
        echo '</td>';

        echo '</tr>';
    }

    echo '</tbody></table>';
    break;

    

  case 'modules':
    $pdo = require __DIR__ . '/../config/db.php';
    require __DIR__ . '/../src/Repository/ModuleRepository.php';
    $repo = new ModuleRepository($pdo);
    $modules  = $repo->findAll();
    echo '<h1>Liste des modules</h1>';
    echo '<p><a href="?route=module-create">+ Créer un module</a></p>';
    echo '<p>Nombre de modules : ' . count($modules) . '</p>';
    if (count($modules) === 0) {
    echo '<p>Aucun module.</p>';
    } else {
    echo '<ul>';
    foreach ($modules as $m) {
    echo '<li>';
    echo h($m['nom']) . ' (' . (int)$m['duree_heures'] . 'h) ';
    echo '<a href="?route=module-edit&id=' . h($m['id']) . '">Modifier</a> | ';
    echo '<a href="?route=module-delete&id=' . h($m['id']) . '" onclick="return confirm(\'Supprimer ce module ?\');">Supprimer</a>';
    echo '</li>';
    }
    echo '</ul>';
    }
    break;



  case 'formation-create' :
    $pdo = require __DIR__ . '/../config/db.php';
    require __DIR__ . '/../src/Repository/FormationRepository.php';
    $repo = new FormationRepository($pdo);
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      $repo->create($_POST);
      header('Location: ?route=formations');
      exit; }  
    
   echo '<h1>Créer une formation</h1>';

    echo '<form method="post">';
    echo '<p><label>Nom<br><input name="nom" required></label></p>';
    echo '<p><label>Abréviation<br><input name="abreviation" required></label></p>';
    echo '<p><label>Durée (mois)<br><input type="number" name="duree_mois" min="1" required></label></p>';
    echo '<p><label>Niveau RNCP<br><input name="niveau_rncp" required></label></p>';
    echo '<p><label><input type="checkbox" name="is_public" value="1"> Formation publique</label></p>';
    echo '<p><button type="submit">Créer</button></p>';
    echo '</form>';

    echo '<p><a href="?route=formations">Retour à la liste</a></p>';
    break;



  case 'module-create':
    $pdo = require __DIR__ . '/../config/db.php';
    require __DIR__ . '/../src/Repository/ModuleRepository.php';

    $repo = new ModuleRepository($pdo);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $repo->create($_POST);

        header('Location: ?route=modules');
        exit;
    }

    echo '<h1>Créer un module</h1>';
    echo '<form method="post">';
    echo '<p><label>Nom<br><input name="nom" required></label></p>';
    echo '<p><label>Durée (heures)<br><input type="number" name="duree_heures" min="1" required></label></p>';
    echo '<p><button type="submit">Créer</button></p>';
    echo '</form>';

    echo '<p><a href="?route=modules">Retour</a></p>';
    break;



  case 'formation-delete':
    $pdo = require __DIR__ . '/../config/db.php';
    require __DIR__ . '/../src/Repository/FormationRepository.php';

    $repo = new FormationRepository($pdo);

    $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
    if ($id > 0) {
        $repo->delete($id);
    }

    header('Location: ?route=formations');
    exit;
  


  case 'module-delete':
    $pdo = require __DIR__ . '/../config/db.php';
    require __DIR__ . '/../src/Repository/ModuleRepository.php';

    $repo = new ModuleRepository($pdo);

    $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
    if ($id > 0) {
        $repo->delete($id);
    }

    header('Location: ?route=modules');
    exit;



  case 'formation-show':
    $pdo = require __DIR__ . '/../config/db.php';
    require __DIR__ . '/../src/Repository/FormationRepository.php';
    require __DIR__ . '/../src/Repository/ModuleRepository.php';

    $moduleRepo = new ModuleRepository($pdo);
    $tousModules = $moduleRepo->findAll();

    $repo = new FormationRepository($pdo);

    $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
    if ($id <= 0) {
        echo "<p>ID invalide</p>";
        break;
    }

    $formation = $repo->findById($id);
    if (!$formation) {
        echo "<p>Formation introuvable</p>";
        break;
    }

    $modulesAssocies = $repo->getModules($id);

    echo "<h1>Détail formation</h1>";
    echo "<p><strong>Nom :</strong> " . h($formation['nom']) . "</p>";
    echo "<p><strong>Abréviation :</strong> " . h($formation['abreviation']) . "</p>";
    echo '<p><a href="?route=formation-edit&id=' . h($id) . '">Modifier cette formation</a></p>';
    echo "<h2>Modules associés</h2>";

    if (count($modulesAssocies) === 0) {
        echo "<p>Aucun module associé.</p>";
    } else {
        echo "<ul>";
        foreach ($modulesAssocies as $m) {
            echo "<li>";
            echo h($m['nom']) . " (" . (int)$m['duree_heures'] . "h) ";
            echo '<a href="?route=formation-remove-module&id=' . h($id) . '&module_id=' . h($m['id']) . '" onclick="return confirm(\'Retirer ce module ?\');">Retirer</a>';
            echo "</li>";
        }
        echo "</ul>";
    }

    echo "<h2>Ajouter un module</h2>";

    echo '<form method="post" action="?route=formation-add-module&id=' . h($id) . '">';
    echo '<select name="module_id" required>';

    foreach ($tousModules as $m)
    {
        echo '<option value="' . h($m['id']) . '">' . h($m['nom']) . ' (' . (int)$m['duree_heures'] . 'h)</option>';
    }

    echo '</select> ';
    echo '<button type="submit">Ajouter</button>';
    echo '</form>';

    echo '<p><a href="?route=formations">Retour</a></p>';
    break;



 case 'formation-add-module':
    $pdo = require __DIR__ . '/../config/db.php';
    require __DIR__ . '/../src/Repository/FormationRepository.php';

    $repo = new FormationRepository($pdo);

    $formationId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
    $moduleId = isset($_POST['module_id']) ? (int)$_POST['module_id'] : 0;

    if ($formationId > 0 && $moduleId > 0) {
      if (!$repo->hasModule($formationId, $moduleId)) {  
        $repo->addModule($formationId, $moduleId);
    }
    }

    header('Location: ?route=formation-show&id=' . $formationId);
    exit;



 case 'formation-remove-module':
    $pdo = require __DIR__ . '/../config/db.php';
    require __DIR__ . '/../src/Repository/FormationRepository.php';

    $repo = new FormationRepository($pdo);

    $formationId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
    $moduleId = isset($_GET['module_id']) ? (int)$_GET['module_id'] : 0;

    if ($formationId > 0 && $moduleId > 0) {
        $repo->removeModule($formationId, $moduleId);
    }

    header('Location: ?route=formation-show&id=' . $formationId);
    exit;
  
  

  case 'formation-edit':
    $pdo = require __DIR__ . '/../config/db.php';
    require __DIR__ . '/../src/Repository/FormationRepository.php';

    $repo = new FormationRepository($pdo);

    $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
    if ($id <= 0) {
        echo "<p>ID invalide</p>";
        break;
    }

    $formation = $repo->findById($id);
    if (!$formation) {
        echo "<p>Formation introuvable</p>";
        break;
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $repo->update($id, $_POST);
        header('Location: ?route=formation-show&id=' . $id);
        exit;
    }

    echo '<h1>Modifier une formation</h1>';

    echo '<form method="post">';
    echo '<p><label>Nom<br><input name="nom" required value="' . h($formation['nom']) . '"></label></p>';
    echo '<p><label>Abréviation<br><input name="abreviation" required value="' . h($formation['abreviation']) . '"></label></p>';
    echo '<p><label>Durée (mois)<br><input type="number" name="duree_mois" min="1" required value="' . h($formation['duree_mois']) . '"></label></p>';
    echo '<p><label>Niveau RNCP<br><input name="niveau_rncp" required value="' . h($formation['niveau_rncp']) . '"></label></p>';

    $checked = ((int)$formation['is_public'] === 1) ? 'checked' : '';
    echo '<p><label><input type="checkbox" name="is_public" value="1" ' . $checked . '> Formation publique</label></p>';

    echo '<p><button type="submit">Enregistrer</button></p>';
    echo '</form>';

    echo '<p><a href="?route=formation-show&id=' . h($id) . '">Annuler</a></p>';
    break;



  case 'module-edit':
    $pdo = require __DIR__ . '/../config/db.php';
    require __DIR__ . '/../src/Repository/ModuleRepository.php';

    $repo = new ModuleRepository($pdo);

    $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
    if ($id <= 0) {
        echo "<p>ID invalide</p>";
        break;
    }

    $module = $repo->findById($id);
    if (!$module) {
        echo "<p>Module introuvable</p>";
        break;
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $repo->update($id, $_POST);
        header('Location: ?route=modules');
        exit;
    }

    echo '<h1>Modifier un module</h1>';

    echo '<form method="post">';
    echo '<p><label>Nom<br><input name="nom" required value="' . h($module['nom']) . '"></label></p>';
    echo '<p><label>Durée (heures)<br><input type="number" name="duree_heures" min="1" required value="' . h($module['duree_heures']) . '"></label></p>';
    echo '<p><button type="submit">Enregistrer</button></p>';
    echo '</form>';

    echo '<p><a href="?route=modules">Annuler</a></p>';
    break;



    
    default:
    http_response_code(404);
    echo '<h1>404 - Page introuvable</h1>';
    echo '<p>Route inconnue : ' . h($route) . '</p>';
    break;

  
}


?>
</body>
</html>

