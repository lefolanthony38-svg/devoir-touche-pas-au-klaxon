# Touche pas au klaxon

Intranet de covoiturage entre les agences de l'entreprise.
Projet PHP orienté objet en architecture MVC, avec MySQL, Bootstrap et Sass.

## Prérequis

- PHP 8.2 ou plus
- MySQL (par exemple avec XAMPP)
- Composer
- Node.js et npm

## Installation

1. Cloner le dépôt :
   ```
   git clone https://github.com/lefolanthony38-svg/devoir-touche-pas-au-klaxon.git
   cd devoir-touche-pas-au-klaxon
   ```
2. Installer les dépendances PHP :
   ```
   composer install
   ```
3. Installer les dépendances front et compiler le CSS :
   ```
   npm install
   npm run build:css
   ```
4. Créer la base de données en important, dans cet ordre :
   - `database/schema.sql` (crée la base `tpak` et les tables)
   - `database/seed.sql` (le jeu d'essai)
5. Copier `config/config.example.php` en `config/config.php`, puis y mettre ses identifiants MySQL.
6. Lancer le serveur :
   ```
   php -S localhost:8000 -t public
   ```
7. Ouvrir http://localhost:8000

## Identifiants de test

| Rôle | Email | Mot de passe |
|---|---|---|
| Administrateur | admin@tpak.fr | 123456789 |
| Utilisateur | sophie.dubois@email.fr | 123456789 |

## Qualité du code

- Analyse statique (PHPStan, niveau 5) :
  ```
  php vendor/bin/phpstan analyse
  ```
- Tests des écritures en base (PHPUnit) :
  ```
  php vendor/bin/phpunit
  ```