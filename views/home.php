<!doctype html>
<html lang="fr">
<?php
$pageDescription = 'TomTroc met en relation les lecteurs pour partager et échanger leurs livres.';
require __DIR__ . '/partials/head.php';
?>
<body class="page-home">
    <?php require __DIR__ . '/partials/header.php'; ?>

    <main>
        <section class="hero" aria-labelledby="hero-title">
            <div class="hero-art">
                <figure class="hero-photo">
                    <img src="public/images/home-bookshop-hamza.png" alt="Un homme lit devant une librairie remplie de livres d’occasion">
                    <figcaption class="image-credit">Hamza</figcaption>
                </figure>
            </div>

            <div class="hero-copy">
                <h1 id="hero-title">Rejoignez nos lecteurs passionnés</h1>
                <p class="hero-intro">Donnez une nouvelle vie à vos livres en les échangeant avec d'autres amoureux de la lecture. Nous croyons en la magie du partage de connaissances et d'histoires à travers les livres.</p>
                <a class="button button-green" href="index.php?page=livres">Découvrir</a>
            </div>
        </section>

        <section class="catalogue section-wrap" id="catalogue" aria-labelledby="catalogue-title">
            <div class="section-heading">
                <h2 id="catalogue-title">Les derniers livres ajoutés</h2>
            </div>

            <div class="book-grid home-book-grid">
                <?php if ($livres === []): ?>
                    <p class="empty-results">Aucun livre n’a encore été proposé à l’échange.</p>
                <?php else: ?>
                    <?php foreach ($livres as $livre): ?>
                        <a class="book-card-link" href="index.php?page=livre&amp;id=<?= $livre->getId() ?>" aria-label="Voir le détail de <?= htmlspecialchars($livre->getTitle(), ENT_QUOTES, 'UTF-8') ?>">
                            <article class="book-card">
                                <div class="cover cover-<?= htmlspecialchars($livre->getCoverColor(), ENT_QUOTES, 'UTF-8') ?>">
                                    <?php if ($livre->getImagePath() !== null): ?>
                                        <img class="cover-image" src="<?= htmlspecialchars($livre->getImagePath(), ENT_QUOTES, 'UTF-8') ?>" alt="Couverture du livre <?= htmlspecialchars($livre->getTitle(), ENT_QUOTES, 'UTF-8') ?>" loading="lazy">
                                    <?php else: ?>
                                        <span class="cover-label"><?= htmlspecialchars($livre->getGenre(), ENT_QUOTES, 'UTF-8') ?></span>
                                        <span class="cover-title"><?= htmlspecialchars($livre->getTitle(), ENT_QUOTES, 'UTF-8') ?></span>
                                        <span class="cover-author"><?= htmlspecialchars($livre->getAuthor(), ENT_QUOTES, 'UTF-8') ?></span>
                                    <?php endif; ?>
                                </div>
                                <div class="book-info">
                                    <div>
                                        <h3><?= htmlspecialchars($livre->getTitle(), ENT_QUOTES, 'UTF-8') ?></h3>
                                        <p><?= htmlspecialchars($livre->getAuthor(), ENT_QUOTES, 'UTF-8') ?></p>
                                        <p class="book-seller">Vendu par : <?= htmlspecialchars($livre->getSellerPseudo(), ENT_QUOTES, 'UTF-8') ?></p>
                                    </div>
                                    <span class="available">Disponible</span>
                                </div>
                            </article>
                        </a>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </section>

        <section class="how-it-works" id="fonctionnement" aria-labelledby="how-title">
            <div class="section-wrap how-inner">
                <div class="how-heading">
                    <h2 id="how-title">Comment ça marche ?</h2>
                    <p class="how-intro">Échanger des livres avec TomTroc c'est simple et amusant ! Suivez ces étapes pour commencer :</p>
                </div>
                <ol class="steps">
                    <li><p>Inscrivez-vous gratuitement sur notre plateforme.</p></li>
                    <li><p>Ajoutez les livres que vous souhaitez échanger à votre profil.</p></li>
                    <li><p>Parcourez les livres disponibles chez d'autres membres.</p></li>
                    <li><p>Proposez un échange et discutez avec d'autres passionnés de lecture.</p></li>
                </ol>
                <div class="how-actions">
                    <a class="button button-light" href="index.php?page=livres">Voir tous les livres</a>
                </div>
            </div>
        </section>

        <figure class="values-banner">
            <picture>
                <source media="(max-width: 560px)" srcset="public/images/clay-banks-4uH8rdyEbH4-unsplash%201.png">
                <img src="public/images/values-library-banner.png" alt="Une lectrice devant des rayonnages de livres" loading="lazy">
            </picture>
        </figure>

        <section class="values-section" aria-labelledby="values-title">
            <article class="section-wrap values-article">
                <h2 id="values-title">Nos valeurs</h2>
                <div class="values-copy">
                    <p>Chez Tom Troc, nous mettons l'accent sur le partage, la découverte et la communauté. Nos valeurs sont ancrées dans notre passion pour les livres et notre désir de créer des liens entre les lecteurs. Nous croyons en la puissance des histoires pour rassembler les gens et inspirer des conversations enrichissantes.</p>
                    <p class="values-highlight">Notre association a été fondée avec une conviction profonde : chaque livre mérite d'être lu et partagé.</p>
                    <p>Nous sommes passionnés par la création d'une plateforme conviviale qui permet aux lecteurs de se connecter, de partager leurs découvertes littéraires et d'échanger des livres qui attendent patiemment sur les étagères.</p>
                </div>
                <p class="values-signature"><span>L'équipe de Tom Troc</span><img src="public/images/green-heart.svg" alt="" aria-hidden="true"></p>
            </article>
        </section>
    </main>

    <?php require __DIR__ . '/partials/footer.php'; ?>
</body>
</html>
