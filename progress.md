# Suivi d’avancement — Projet FormaTech Futur (BTS SIO SLAM)

## Jour 1 — Socle technique (fait)
- Mise en place du projet sous XAMPP (Apache/MySQL) et structure des dossiers (public, src, views, config, sql, scripts, assets).
- Initialisation Git + commits réguliers (historique consultable via `git log`).
- Installation Composer + Carbon, test fonctionnel : `public/test_carbon.php` (affiche date/heure).
- Création de la base `formatech` + import du schéma SQL : `sql/schema.sql` (tables : formations, modules, formation_module, salles).
- Connexion PDO MySQL configurée : `config/db.php` + test fonctionnel : `public/test_db.php` (DB OK).

## Mise à jour (aujourd’hui)
- ✅ Socle technique validé : Git + schéma SQL importé + PDO OK + Carbon OK.
- ⏳ Prochaine tâche : réaliser le diagramme de classes (UML) avec StarUML et l’ajouter aux livrables (export image/PDF).

## Prochaine étape (Jour 2)
- Inspecter `datas.php` puis écrire `scripts/import.php` pour importer les données en base.
- Début FP1 : affichage + CRUD Formations/Modules + associations.