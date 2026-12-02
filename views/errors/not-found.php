<!doctype html>
<html lang="fr">
<?php
$pageDescription = 'Le livre demandé est introuvable sur TomTroc.';
require __DIR__ . '/../partials/head.php';
?>
<body>
    <?php require __DIR__ . '/../partials/header.php'; ?>

    <main class="section-wrap not-found-page">
        <p class="eyebrow">Erreur 404</p>
        <h1>Ce livre est introuvable.</h1>
        <p>Il a peut-être déjà trouvé un nouveau lecteur.</p>
        <a class="button button-green" href="index.php?page=livres">Voir tous les livres</a>
    </main>

    <?php require __DIR__ . '/../partials/footer.php'; ?>
</body>
</html>
