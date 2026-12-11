# Initialiser la base de données TomTroc

Le projet utilise MySQL/MariaDB avec l'extension PDO de PHP. Aucun paquet externe n'est nécessaire.

## Avec XAMPP

1. Démarrer **MySQL** depuis le panneau XAMPP.
2. Ouvrir `http://localhost/phpmyadmin`.
3. Dans phpMyAdmin, ouvrir l'onglet **Importer** et importer `schema.sql`.
4. Importer ensuite `sample-data.sql` pour ajouter les lecteurs et livres d'exemple.
5. Importer `library-schema.sql` pour ajouter le statut de chaque livre.
6. Importer `messaging-schema.sql` pour créer les tables de conversations et de messages.
7. Recharger l'accueil ou ouvrir `index.php?page=livres`.

Si `tomtroc` existe déjà, ne réimporte pas `schema.sql` ni `sample-data.sql` : importe `library-schema.sql` pour ajouter le statut aux livres et, si nécessaire, `messaging-schema.sql` pour créer les tables de messagerie.

Les paramètres sont centralisés dans `.env` à la racine du projet. Si ce fichier n'existe pas, copie `.env.example` sous le nom `.env`, puis renseigne les identifiants MySQL. Le fichier `.env` est ignoré par Git afin que le mot de passe ne soit pas publié. En environnement serveur, les variables `DB_HOST`, `DB_NAME`, `DB_USER` et `DB_PASSWORD` définies dans l'environnement PHP sont prioritaires sur `.env`.

Les livres ont un statut `available` (Disponible), `reserved` (Réservé) ou `unavailable` (Indisponible). Seuls les livres disponibles apparaissent dans le catalogue public. Le statut est stocké dans `books.status`; `books.is_available` est maintenu pour compatibilité avec les anciennes requêtes du projet.

Les images téléversées depuis **Mon compte** sont acceptées aux formats JPG, PNG, GIF et WebP, jusqu'à 5 Mo, puis enregistrées dans `public/uploads/books/`. Une image reste facultative ; sans image, le site affiche une couverture de remplacement.

Les comptes présents dans `sample-data.sql` servent à afficher les pseudos des vendeurs. Pour créer et utiliser un compte de connexion, passe par `index.php?page=inscription` : le mot de passe est enregistré sous forme de hash. Les comptes d'exemple n'ont pas de mot de passe de démonstration documenté.

Pour attribuer les avatars de démonstration à CamilleClubLit, Hugo1990_12 et Juju1432 dans une base déjà créée, importer `sample-avatars.sql`.

La messagerie est réservée aux utilisateurs connectés. Depuis la fiche d'un livre, le bouton **Envoyer un message** ouvre une conversation avec son propriétaire. Les messages sont conservés dans `messages` et les conversations dans `conversations` ; le compteur de l'en-tête reflète le nombre de messages non lus.
