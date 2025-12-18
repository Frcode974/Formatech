# Suivi d’avancement — Projet FormaTech Futur (BTS SIO SLAM)

## Jour 1 — Socle technique (fait)
- Mise en place du projet sous XAMPP (Apache/MySQL) et structure des dossiers (public, src, views, config, sql, scripts, assets).
- Initialisation Git + commits réguliers (historique consultable via `git log`).
- Installation Composer + Carbon, test fonctionnel : `public/test_carbon.php` (affiche date/heure).
- Création de la base `formatech` + import du schéma SQL : `sql/schema.sql` (tables : formations, modules, formation_module, salles).
- Connexion PDO MySQL configurée : `config/db.php` + test fonctionnel : `public/test_db.php` (DB OK).

## Jour 2 
- ✅ Diagramme de classes UML réalisé sur draw.io (entités + associations + cardinalités).
- ✅ Export du diagramme (PNG/PDF) et ajout des fichiers dans le dépôt Git (dossier `docs/`).
- ✅ Contrainte respectée : 1 fichier PHP par classe, nom du fichier = nom de la classe.
- ✅ FP1 : routeur minimal opérationnel (`public/index.php`) avec routes `formations` et `modules`.
- ✅ Connexion DB centralisée via `config/db.php` (PDO OK).
- ✅ Repository `FormationRepository` créé et testé (`findAll()`).
- ✅ Intégration de la liste des formations dans la route `?route=formations` (affichage depuis la base).

## JOUR 3 
- ✅ Import des données depuis datas.php (formations, modules, associations formation_module).