# Sen Reservation

Plateforme de réservation de services locaux - Mise en relation clients et prestataires.

## Stack technique

- **Backend** : PHP 8 (orienté objet, sans framework)
- **Base de données** : MySQL
- **Frontend** : HTML5, CSS3, Bootstrap 5
- **JavaScript** : Vanilla JS

## Prérequis

- PHP 8+
- MySQL 5.7+ ou MariaDB
- Serveur web (Apache/Laragon/XAMPP) avec mod_rewrite

## Installation

### 1. Cloner ou copier le projet

Placez le projet dans le dossier de votre serveur web (ex: `C:\laragon\www\Sen reservation`).

### 2. Configurer la base de données

1. Ouvrez phpMyAdmin ou MySQL en ligne de commande
2. Exécutez le script SQL :

```bash
mysql -u root -p < database/schema.sql
```

Ou importez manuellement le fichier `database/schema.sql` via phpMyAdmin.

### 3. Configuration

Éditez `config/database.php` si nécessaire :

```php
return [
    'host'     => 'localhost',
    'dbname'   => 'sen_reservation',
    'charset'  => 'utf8mb4',
    'username' => 'root',
    'password' => '',  // Votre mot de passe MySQL
];
```

### 4. Permissions des dossiers

Créez le dossier `uploads` et assurez-vous qu'il est accessible en écriture :

```bash
mkdir -p public/uploads/services
chmod 755 public/uploads
chmod 755 public/uploads/services
```

### 5. Configuration Apache / .htaccess

Si le projet est dans un sous-dossier, modifiez `public/.htaccess` :

```
RewriteBase /Sen%20reservation/public/
```

Remplacez par votre chemin si différent (ex: `/` pour un virtual host à la racine).

### 6. Mot de passe admin (optionnel)

Pour définir le mot de passe `Admin123!` :

```bash
php database/seed.php
```

## Lancer le projet en local

### Avec Laragon

1. Démarrer Laragon
2. Accéder à : `http://localhost/Sen%20reservation/public/`
3. Ou créer un virtual host pointant vers le dossier `public`

### Avec XAMPP

1. Copier le projet dans `htdocs`
2. Accéder à : `http://localhost/Sen%20reservation/public/`

### Avec le serveur PHP intégré

```bash
cd "Sen reservation/public"
php -S localhost:8000
```

Puis ouvrir : `http://localhost:8000`

## Identifiants par défaut

| Rôle  | Email                     | Mot de passe  |
|-------|---------------------------|---------------|
| Admin | admin@senreservation.com  | `password`*   |

*Par défaut (après import du schéma). Exécutez `php database/seed.php` pour définir le mot de passe sécurisé `Admin123!`.

## Structure du projet

```
/config          Configuration (DB, app, mail)
/controllers     Contrôleurs MVC
/core            Router, Database, Middleware
/database        Schéma SQL et scripts
/models          Modèles (User, Service, Booking...)
/public          Point d'entrée, assets, uploads
/uploads         Images uploadées (créé automatiquement)
/views           Vues PHP
```

## Fonctionnalités

- **Authentification** : Inscription, connexion, rôles (admin, client, prestataire)
- **Espace client** : Recherche, filtres, réservation, avis
- **Espace prestataire** : Création de services, gestion des réservations
- **Admin** : Dashboard, gestion utilisateurs, catégories, services
- **Sécurité** : CSRF, XSS, SQL injection, mots de passe hashés

## Licence

Projet éducatif - Tous droits réservés.
