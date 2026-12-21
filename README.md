# TomTroc

TomTroc est une application de mise en relation pour échanger des livres. Le projet utilise PHP orienté objet, le modèle MVC, HTML, CSS et MySQL/MariaDB, sans bibliothèque tierce.

## Prérequis

- PHP 8.0 ou supérieur, avec les extensions `pdo_mysql` et `fileinfo`. `mbstring` est recommandé.
- MySQL ou MariaDB, sur le port par défaut 3306.
- Un navigateur. Sous Windows, XAMPP fournit PHP, MariaDB et phpMyAdmin.

## Installation locale avec XAMPP

1. Récupérez le projet depuis GitHub et ouvrez un terminal à la racine du dossier, là où se trouve `index.php`.
2. Dans le panneau XAMPP, démarrez **MySQL** et **Apache** pour accéder à phpMyAdmin.
3. Ouvrez [phpMyAdmin](http://localhost/phpmyadmin), créez une base nommée `tomtroc` avec l’interclassement `utf8mb4_unicode_ci`, puis sélectionnez cette base.
4. Dans **Importer**, sélectionnez `database/tomtroc.sql` et lancez l’import. Le fichier contient les tables et des données d’exemple.
5. Si `.env` n’existe pas, copiez `.env.example` vers `.env` à la racine et renseignez vos identifiants MySQL.

Sous PowerShell, la copie se fait avec

```powershell
Copy-Item .env.example .env
```

Le fichier `.env` peut contenir, par exemple

```dotenv
DB_HOST=localhost
DB_NAME=tomtroc
DB_USER=root
DB_PASSWORD=""
```

Renseignez le mot de passe de votre compte MySQL si vous en avez défini un. Les variables déjà présentes dans l’environnement PHP sont prioritaires sur `.env`. Ce fichier est ignoré par Git.

## Démarrer le site

Depuis la racine du projet, lancez le serveur de développement PHP

```powershell
php -S localhost:8000 -t .
```

Si PHP n’est pas dans votre `PATH`, utilisez son chemin XAMPP, par exemple

```powershell
& 'C:\xampp_8\php\php.exe' -S localhost:8000 -t .
```

Adaptez le chemin au dossier d’installation de XAMPP. Ouvrez [http://localhost:8000](http://localhost:8000). Pour arrêter le serveur, utilisez `Ctrl+C` dans le terminal. Ce serveur est destiné au développement local.

## Vérifier le fonctionnement

1. Consultez **Nos livres à l’échange** et ouvrez une fiche livre.
2. Créez un compte depuis **Inscription**, puis connectez-vous. Les comptes d’exemple servent au catalogue et aucun mot de passe de démonstration n’est documenté.
3. Dans **Mon compte**, ajoutez un livre et modifiez vos informations.
4. Pour tester la messagerie, créez un second compte et envoyez un message depuis la fiche d’un livre appartenant à l’autre compte.

## Dépannage

- **Base de données indisponible** — vérifiez que MySQL est démarré, que `.env` contient les bons identifiants et que `tomtroc.sql` a été importé dans la base sélectionnée. Le terminal PHP affiche la cause de l’erreur.
- **Extension PDO ou Fileinfo absente** — activez `pdo_mysql` et `fileinfo` dans le `php.ini` utilisé par PHP. La commande `php --ini` indique le fichier chargé.
- **Image refusée** — les images JPG, PNG, GIF et WebP sont acceptées jusqu’à 5 Mo. Vérifiez aussi `upload_max_filesize`, `post_max_size` et les droits d’écriture dans `public/uploads/books` et `public/uploads/avatars`.
- **Base existante** — sauvegardez-la avant toute réimportation. Le script fourni crée les tables et insère les données dans une base vide.

## Organisation du projet

- `Controller/`, `Model/`, `Manager/`, `Service/` et `Core/` contiennent le code PHP.
- `views/` contient les vues et leurs éléments partagés.
- `css/` et `public/` contiennent les styles, images et polices.
- `database/tomtroc.sql` contient le schéma et les données d’exemple.

