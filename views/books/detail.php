<!doctype html>
<html lang="fr">
<?php
$pageDescription = 'Découvrez le livre « ' . $livre->getTitle() . ' » proposé par un lecteur TomTroc.';
require __DIR__ . '/../partials/head.php';
?>
<body>
    <?php require __DIR__ . '/../partials/header.php'; ?>

    <main class="book-detail-page">
        <a class="text-link book-detail-back" href="index.php?page=livres">← Retour aux livres</a>

        <article class="book-detail">
            <div class="book-detail-copy">
                <h1><?= htmlspecialchars($livre->getTitle(), ENT_QUOTES, 'UTF-8') ?></h1>
                <p class="book-detail-author">de <?= htmlspecialchars($livre->getAuthor(), ENT_QUOTES, 'UTF-8') ?></p>
                <?php if ($livre->getDescription() !== null && $livre->getDescription() !== ''): ?>
                    <hr class="book-detail-divider" aria-hidden="true">
                    <p class="book-section-label">Description</p>
                    <div class="book-detail-description">
                        <?php foreach (preg_split('/\R\s*\R/', trim($livre->getDescription())) as $paragraph): ?>
                            <p><?= nl2br(htmlspecialchars($paragraph, ENT_QUOTES, 'UTF-8')) ?></p>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
                <p class="book-section-label book-owner-heading">Propriétaire</p>
                <div class="book-owner">
                    <?php if ($livre->getSellerAvatarPath() !== null): ?>
                        <img class="seller-avatar" src="<?= htmlspecialchars($livre->getSellerAvatarPath(), ENT_QUOTES, 'UTF-8') ?>" alt="">
                    <?php else: ?>
                        <span class="seller-avatar seller-avatar-fallback" aria-hidden="true"><?= htmlspecialchars(strtoupper(substr($livre->getSellerPseudo(), 0, 1)), ENT_QUOTES, 'UTF-8') ?></span>
                    <?php endif; ?>
                    <span><?= htmlspecialchars($livre->getSellerPseudo(), ENT_QUOTES, 'UTF-8') ?></span>
                </div>
                <a class="button button-green seller-message-button" href="index.php?page=messagerie&amp;destinataire_id=<?= $livre->getOwnerId() ?>">Envoyer un message</a>
            </div>

            <div class="cover cover-<?= htmlspecialchars($livre->getCoverColor(), ENT_QUOTES, 'UTF-8') ?> book-detail-cover">
                <?php if ($livre->getImagePath() !== null): ?>
                    <img class="cover-image" src="<?= htmlspecialchars($livre->getImagePath(), ENT_QUOTES, 'UTF-8') ?>" alt="Couverture du livre <?= htmlspecialchars($livre->getTitle(), ENT_QUOTES, 'UTF-8') ?>">
                <?php else: ?>
                    <span class="cover-label"><?= htmlspecialchars($livre->getGenre(), ENT_QUOTES, 'UTF-8') ?></span>
                    <span class="cover-title"><?= htmlspecialchars($livre->getTitle(), ENT_QUOTES, 'UTF-8') ?></span>
                    <span class="cover-author"><?= htmlspecialchars($livre->getAuthor(), ENT_QUOTES, 'UTF-8') ?></span>
                <?php endif; ?>
            </div>
        </article>
    </main>

    <footer class="site-footer">
        <a class="brand brand-footer" href="index.php"><span class="brand-mark" aria-hidden="true">t.</span><span>TomTroc</span></a>
        <p>Les belles histoires ne restent pas sur une étagère.</p>
    </footer>
</body>
</html>
