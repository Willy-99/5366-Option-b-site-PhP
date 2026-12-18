<a class="book-card-link catalogue-book-link" href="index.php?page=livre&amp;id=<?= $livre->getId() ?>" aria-label="Voir le détail de <?= htmlspecialchars($livre->getTitle(), ENT_QUOTES, 'UTF-8') ?>">
    <article class="book-card catalogue-book-card">
        <div class="cover cover-<?= htmlspecialchars($livre->getCoverColor(), ENT_QUOTES, 'UTF-8') ?>">
            <?php if ($livre->getImagePath() !== null) : ?>
                <img class="cover-image" src="<?= htmlspecialchars(str_replace(' ', '%20', $livre->getImagePath()), ENT_QUOTES, 'UTF-8') ?>" alt="Couverture du livre <?= htmlspecialchars($livre->getTitle(), ENT_QUOTES, 'UTF-8') ?>" loading="lazy">
            <?php else : ?>
                <span class="cover-label"><?= htmlspecialchars($livre->getGenre(), ENT_QUOTES, 'UTF-8') ?></span>
                <span class="cover-title"><?= htmlspecialchars($livre->getTitle(), ENT_QUOTES, 'UTF-8') ?></span>
                <span class="cover-author"><?= htmlspecialchars($livre->getAuthor(), ENT_QUOTES, 'UTF-8') ?></span>
            <?php endif; ?>
        </div>

        <div class="book-info">
            <h3><?= htmlspecialchars($livre->getTitle(), ENT_QUOTES, 'UTF-8') ?></h3>
            <p><?= htmlspecialchars($livre->getAuthor(), ENT_QUOTES, 'UTF-8') ?></p>
            <p class="book-seller">Vendu par : <?= htmlspecialchars($livre->getSellerPseudo(), ENT_QUOTES, 'UTF-8') ?></p>
        </div>
    </article>
</a>
