<?php 
$route = isset($_GET['route']) ? $_GET['route'] : 'formations';
function h($s) {return htmlspecialchars($s,ENT_QUOTES, 'UTF-8');}
?>

<!doctype html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <title>Formatech Futur</title>
</head>

<body>
    <header>
        <a href="?route=formations">Formations</a> |
        <a href="?route=modules">Modules</a>
</header>

<hr>

<?php 
switch ($route) {

    case 'formations':
        $pdo = require __DIR__ . '/../config/db.php';
        require __DIR__ . '/../src/Repository/FormationRepository.php';
        $repo = new FormationRepository($pdo);
        $formations = $repo->findAll();
        echo '<h1>Liste des formations</h1>';
        echo '<p><a href="?route=formation-create">+ Créer une formation</a></p>';
        echo '<p>Nombre de formations : ' .count($formations) . '</p>';
        if (count($formations) === 0) {
        echo '<p>Aucune formation pour le moment.</p>';
        break;}

        echo '<table border="1" cellpading="6" cellspacing="0">';
        echo '<thead><tr>
        <th>ID</th>
        <th>Nom</th>
        <th>Abréviation</th>
        <th>Durée (mois)</th>
        <th>Niveau RNCP</th>
        <th>Public</th>
        </thr></thead><tbody>';

         foreach ($formations as $f) {
      echo '<tr>';
      echo '<td>' . h($f['id'] ?? '') . '</td>';
      echo '<td>' . h($f['nom'] ?? '') . '</td>';
      echo '<td>' . h($f['abreviation'] ?? '') . '</td>';
      echo '<td>' . h($f['duree_mois'] ?? '') . '</td>';
      echo '<td>' . h($f['niveau_rncp'] ?? '') . '</td>';
      echo '<td>' . ((int)($f['is_public'] ?? 0) === 1 ? 'Oui' : 'Non') . '</td>';
      echo '<td><a href="?route=formation-delete&id=' . h($f['id']) . '" onclick="return confirm(\'Supprimer cette formation ?\')">Supprimer</a></td>';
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
    echo '<p>Nobre de modules : ' . count($modules) . '</p>';
    if (count($modules) === 0) {
    echo '<p>Aucun module.</p>';
    } else {
    echo '<ul>';
    foreach ($modules as $m) {
    echo '<li>';
    echo h($m['nom']) . ' (' . (int)$m['duree_heures'] . 'h) ';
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


    
  default:
    http_response_code(404);
    echo '<h1>404 - Page introuvable</h1>';
    echo '<p>Route inconnue : ' . h($route) . '</p>';
    break;
}


?>
</body>
</html>

