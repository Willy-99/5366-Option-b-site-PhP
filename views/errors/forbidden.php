<!doctype html>
<html lang="fr">
<?php
$pageDescription = 'Cette action ne peut pas être effectuée.';
require __DIR__ . '/../partials/head.php';
?>
<body>
    <?php require __DIR__ . '/../partials/header.php'; ?>

    <main class="section-wrap not-found-page">
        <p class="eyebrow">Erreur 403</p>
        <h1>Cette action n’est pas autorisée.</h1>
        <p>Recharge la page puis réessaie.</p>
        <a class="button button-green" href="index.php">Retour à l’accueil</a>
    </main>

    <?php require __DIR__ . '/../partials/footer.php'; ?>
</body>
</html>
