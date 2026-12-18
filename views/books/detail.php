<!doctype html>
<html lang="fr">
<?php
$pageDescription = 'Découvrez le livre « ' . $livre->getTitle() . ' » proposé par un lecteur TomTroc.';
require __DIR__ . '/../partials/head.php';
?>
<body>
    <?php require __DIR__ . '/../partials/header.php'; ?>

    <main class="book-detail-page">
        <nav class="book-detail-breadcrumb" aria-label="Fil d’Ariane">
            <a href="index.php?page=livres">Nos livres</a>
            <span aria-hidden="true">&gt;</span>
            <span aria-current="page"><?= htmlspecialchars($livre->getTitle(), ENT_QUOTES, 'UTF-8') ?></span>
        </nav>

        <article class="book-detail">
            <div class="book-detail-copy">
                <h1><?= htmlspecialchars($livre->getTitle(), ENT_QUOTES, 'UTF-8') ?></h1>
                <p class="book-detail-author">de <?= htmlspecialchars($livre->getAuthor(), ENT_QUOTES, 'UTF-8') ?></p>
                <?php if ($livre->getDescription() !== null && $livre->getDescription() !== '') : ?>
                    <hr class="book-detail-divider" aria-hidden="true">
                    <p class="book-section-label">Description</p>
                    <div class="book-detail-description">
                        <?php foreach (preg_split('/\R\s*\R/', trim($livre->getDescription())) as $paragraph) : ?>
                            <p><?= nl2br(htmlspecialchars($paragraph, ENT_QUOTES, 'UTF-8'), false) ?></p>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
                <p class="book-section-label book-owner-heading">Propriétaire</p>
                <a class="book-owner" href="index.php?page=profil&amp;id=<?= $livre->getOwnerId() ?>" aria-label="Voir le profil de <?= htmlspecialchars($livre->getSellerPseudo(), ENT_QUOTES, 'UTF-8') ?>">
                    <?php if ($livre->getSellerAvatarPath() !== null) : ?>
                        <img class="seller-avatar" src="<?= htmlspecialchars($livre->getSellerAvatarPath(), ENT_QUOTES, 'UTF-8') ?>" alt="">
                    <?php else : ?>
                        <span class="seller-avatar seller-avatar-fallback" aria-hidden="true"><?= htmlspecialchars(strtoupper(substr($livre->getSellerPseudo(), 0, 1)), ENT_QUOTES, 'UTF-8') ?></span>
                    <?php endif; ?>
                    <span><?= htmlspecialchars($livre->getSellerPseudo(), ENT_QUOTES, 'UTF-8') ?></span>
                </a>
                <?php if ($livre->getStatus() !== 'available') : ?>
                    <p class="book-detail-status">Statut : <?= htmlspecialchars(['reserved' => 'Réservé', 'unavailable' => 'Indisponible'][$livre->getStatus()] ?? 'Indisponible', ENT_QUOTES, 'UTF-8') ?></p>
                <?php endif; ?>
                <?php if ((int) ($_SESSION['user_id'] ?? 0) === $livre->getOwnerId()) : ?>
                    <a class="button button-light seller-message-button" href="index.php?page=modifier-livre&amp;id=<?= $livre->getId() ?>">Modifier mon livre</a>
                <?php elseif ($livre->getStatus() === 'available') : ?>
                    <a class="button button-green seller-message-button" href="index.php?page=messagerie&amp;destinataire_id=<?= $livre->getOwnerId() ?>&amp;livre_id=<?= $livre->getId() ?>">Envoyer un message</a>
                <?php endif; ?>
            </div>

            <div class="cover cover-<?= htmlspecialchars($livre->getCoverColor(), ENT_QUOTES, 'UTF-8') ?> book-detail-cover">
                <?php if ($livre->getImagePath() !== null) : ?>
                    <img class="cover-image" src="<?= htmlspecialchars(str_replace(' ', '%20', $livre->getImagePath()), ENT_QUOTES, 'UTF-8') ?>" alt="Couverture du livre <?= htmlspecialchars($livre->getTitle(), ENT_QUOTES, 'UTF-8') ?>">
                <?php else : ?>
                    <span class="cover-label"><?= htmlspecialchars($livre->getGenre(), ENT_QUOTES, 'UTF-8') ?></span>
                    <span class="cover-title"><?= htmlspecialchars($livre->getTitle(), ENT_QUOTES, 'UTF-8') ?></span>
                    <span class="cover-author"><?= htmlspecialchars($livre->getAuthor(), ENT_QUOTES, 'UTF-8') ?></span>
                <?php endif; ?>
            </div>
        </article>
    </main>

    <?php require __DIR__ . '/../partials/footer.php'; ?>
</body>
</html>
