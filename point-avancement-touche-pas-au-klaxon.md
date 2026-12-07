# Point d'avancement — Touche pas au klaxon (devoir MVC PHP)

Mis à jour le 07/12/2026. À relire pour reprendre dans une nouvelle conversation.

## Le devoir en bref
Intranet de covoiturage entre agences, en PHP orienté objet avec une architecture MVC, MySQL, Bootstrap + Sass (palette imposée : `#f1f8fc` `#0074c7` `#00497c` `#384050` `#cd2c2e` `#82b864`), DocBlock, PHPStan, PHPUnit (au minimum les écritures en base), routeur `izniburak/router`, messages flash après chaque écriture.
Livrable : PDF `LEFOL_Anthony_Touche_pas_au_klaxon.pdf` avec le lien GitHub public, le MCD en image, le MLD en texte, la procédure d'installation et les identifiants admin + utilisateur.

Méthode de travail : mode prof (questions, puis indice, puis solution seulement si je bloque). Le brouillon du projet est dans Claude Docs ; les notions à réviser sont tenues à part.

## Fait
- **MCD** (Looping) : Employe, Agence, Trajet ; associations « propose », « part de », « arrive à » ; cardinalités 0,n côté Employé/Agence et 1,1 côté Trajet. Rôles nommés pour éviter `id_agence_1`.
- **MLD** :
  - Employe (<u>id_employe</u>, nom, prenom, telephone, email, mot_de_passe, admin)
  - Agence (<u>id_agence</u>, nom)
  - Trajet (<u>id_trajet</u>, date_heure_depart, date_heure_arrivee, nb_places_total, nb_places_dispo, #id_agence_arrivee, #id_agence_depart, #id_employe)
- **`database/schema.sql`** : `CREATE DATABASE IF NOT EXISTS tpak` en utf8mb4, `CREATE TABLE IF NOT EXISTS`, dans l'ordre employe → agence → trajet, clés étrangères avec `ON DELETE RESTRICT` (+ `ON UPDATE CASCADE`).
- **`database/seed.sql`** : 21 employés (dont Admin, `admin@tpak.fr`, admin = TRUE), 12 agences, 10 trajets. Jeu d'essai avec un trajet passé, un trajet complet futur, deux partiels, l'employé 5 auteur de 3 trajets, des dates jusqu'en juillet 2027. Mot de passe de test haché avec `password_hash` (bcrypt) ; le mot de passe en clair ira seulement dans le README et le PDF.
- **Import dans phpMyAdmin** réussi. Requête de l'accueil testée (7 lignes) :
  ```sql
  SELECT * FROM trajet WHERE nb_places_dispo > 0 AND date_heure_depart > NOW() ORDER BY date_heure_depart;
  ```
- **Pages prévues** (7 vues) : connexion, accueil (s'adapte selon connecté / non connecté), formulaire de trajet (création + modification), admin : liste des utilisateurs, liste des agences, liste des trajets, formulaire d'agence.
- **Plan du README** : présentation, outils requis (XAMPP / PHP 8 / MySQL / Composer), installation (`composer install`, `schema.sql` puis `seed.sql`, copier `config.example.php` en `config.php`), utilisation + comptes de test.
- **Environnement** : XAMPP, PHP 8.2.12, Composer installé (PHP dans le PATH). Projet déplacé dans `C:\dev\` (erreur Git « Filename too long » avec l'ancien chemin).
- **Composer** : `izniburak/router` installé, autoload PSR-4 `"App\\": "src/"`.
- **Arborescence** : `config/`, `database/`, `public/index.php`, `src/Controllers|Models|Views`, `vendor/` (ignoré).
- **Git / GitHub** : dépôt public `devoir-touche-pas-au-klaxon`, branche `main`, premier commit poussé. `.gitignore` contient `/vendor/` et `/config/config.php`.
- **Config** : `config/config.php` (host `localhost`, dbname `tpak`, username `root`, password vide), non versionné ; `config/config.example.php` versionné avec des `...`.
- **`src/Models/Database.php`** : singleton PDO (`private static ?PDO $pdo`), options `ERRMODE_EXCEPTION` et `FETCH_ASSOC`, charset utf8mb4.

## En cours — là où on s'est arrêté
Test de la connexion dans `public/index.php` (route `/` qui affiche `Trajets en base : 10`).
Erreur obtenue : `Class "App\Models\Database" not found`.
Pistes à vérifier, dans l'ordre :
1. `composer dump-autoload`, puis recharger.
2. Le haut de `Database.php` : `<?php`, `namespace App\Models;`, `use PDO;`.
3. Le fichier est bien `src/Models/Database.php` (D et M majuscules).

Ensuite : couper MySQL et observer l'exception (base de la future gestion d'erreurs), puis commit + push.

## Points à surveiller
- Le dossier dans `C:\dev` s'appelle « Touche pas au klaxon » (avec des espaces) : le guide GitHub recommande un nom comme `devoir-touche-pas-au-klaxon`.
- Tenir le MLD rendu, Looping et les scripts SQL identiques (noms de colonnes).
- Serveur de dev : `php -S localhost:8000 -t public` (MySQL démarré dans XAMPP).

## Étapes suivantes (plan)
1. Débloquer l'autoload, tester la connexion, commit.
2. Modèles : `Trajet` (requête de l'accueil), `Agence`, `Employe`.
3. Premier contrôleur + première vue : page d'accueil.
4. Authentification : connexion / déconnexion, session, rôles, header selon le rôle.
5. Espace utilisateur : modale de détails, créer / modifier / supprimer ses trajets, validations, messages flash, CSRF.
6. Tableau de bord admin : utilisateurs, CRUD agences (attraper l'erreur RESTRICT), liste + suppression des trajets.
7. Style : Sass + variables Bootstrap.
8. Qualité : DocBlock, PHPStan, tests PHPUnit des écritures.
9. Livrables : README, image du MCD, MLD texte, PDF final.
