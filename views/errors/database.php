<!doctype html>
<html lang="fr">
<?php
$pageDescription = 'La base de données TomTroc est momentanément indisponible ou incomplète.';
require __DIR__ . '/../partials/head.php';
?>
<body>
    <main class="catalogue-intro">
        <p class="eyebrow">Base de données indisponible</p>
        <h1>TomTroc ne peut pas accéder à la bibliothèque.</h1>
        <p>Vérifiez que MySQL est démarré et que les identifiants de <code>config/database.local.php</code> sont corrects.</p>
        <p>Si la base existe déjà, importez aussi <code>database/messaging-schema.sql</code> après <code>database/schema.sql</code> et <code>database/sample-data.sql</code>.</p>
        <p>Le détail de l’erreur est disponible dans le terminal qui exécute PHP.</p>
    </main>
</body>
</html>
