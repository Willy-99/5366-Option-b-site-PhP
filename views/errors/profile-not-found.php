<!doctype html>
<html lang="fr">
<?php
$pageDescription = 'Le profil demandé est introuvable sur TomTroc.';
require __DIR__ . '/../partials/head.php';
?>
<body>
    <?php require __DIR__ . '/../partials/header.php'; ?>

    <main class="section-wrap not-found-page">
        <p class="eyebrow">Erreur 404</p>
        <h1>Ce profil est introuvable.</h1>
        <p>Ce lecteur n’existe plus ou le lien est incorrect.</p>
        <a class="button button-green" href="index.php?page=livres">Voir les livres</a>
    </main>

    <?php require __DIR__ . '/../partials/footer.php'; ?>
</body>
</html>
