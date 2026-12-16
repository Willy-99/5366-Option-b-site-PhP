<!doctype html>
<html lang="fr">
<?php
$pageDescription = 'La page demandée est introuvable sur TomTroc.';
require __DIR__ . '/../partials/head.php';
?>
<body>
    <?php require __DIR__ . '/../partials/header.php'; ?>

    <main class="section-wrap not-found-page">
        <p class="eyebrow">Erreur 404</p>
        <h1>Cette page est introuvable.</h1>
        <p>L’adresse demandée n’existe pas ou a été déplacée.</p>
        <a class="button button-green" href="index.php">Retour à l’accueil</a>
    </main>

    <?php require __DIR__ . '/../partials/footer.php'; ?>
</body>
</html>
