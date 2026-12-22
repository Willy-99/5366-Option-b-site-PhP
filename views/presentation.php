<!doctype html>
<html lang="fr">
<?php
$pageDescription = 'Découvrez les valeurs de partage, de découverte et de communauté de Tom Troc.';
require __DIR__ . '/partials/head.php';
?>
<body>
    <?php require __DIR__ . '/partials/header.php'; ?>

    <main class="presentation-page">
        <figure class="presentation-banner-image">
            <img src="public/images/livres-bibliotheque.jpg" alt="Rayonnages remplis de livres dans une bibliothèque">
        </figure>

        <section aria-labelledby="presentation-title">
        <div class="values-title-band">
            <div class="section-wrap">
                <p class="eyebrow">Notre démarche</p>
                <h1 id="presentation-title">Nos valeurs</h1>
            </div>
        </div>

        <div class="values-content">
            <div class="section-wrap values-copy">
                <p>Chez Tom Troc, nous mettons l'accent sur le partage, la découverte et la communauté. Nos valeurs sont ancrées dans notre passion pour les livres et notre désir de créer des liens entre les lecteurs. Nous croyons en la puissance des histoires pour rassembler les gens et inspirer des conversations enrichissantes.</p>
                <p>Notre association a été fondée avec une conviction profonde : chaque livre mérite d'être lu et partagé.</p>
                <p>Nous sommes passionnés par la création d'une plateforme conviviale qui permet aux lecteurs de se connecter, de partager leurs découvertes littéraires et d'échanger des livres qui attendent patiemment sur les étagères.</p>
                <p class="values-signature">L'équipe de Tom Troc</p>
            </div>
        </div>
        </section>
    </main>

    <?php require __DIR__ . '/partials/footer.php'; ?>
</body>
</html>
