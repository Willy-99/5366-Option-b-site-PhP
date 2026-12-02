<!doctype html>
<html lang="fr">
<?php
$pageDescription = 'Parcourez les livres proposés à l’échange par les lecteurs TomTroc.';
require __DIR__ . '/../partials/head.php';
?>
<body>
    <?php require __DIR__ . '/../partials/header.php'; ?>

    <main class="catalogue-page">
        <section class="catalogue-intro" aria-labelledby="catalogue-title">
            <div class="catalogue-toolbar">
                <h1 id="catalogue-title">Nos livres à l’échange</h1>
                <form class="book-search" action="index.php" method="get" role="search">
                    <input type="hidden" name="page" value="livres">
                    <label class="visually-hidden" for="book-search">Rechercher un livre</label>
                    <svg class="book-search-icon" width="17" height="17" viewBox="0 0 17 17" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <path d="M14.5 7.5C14.5 11.366 11.366 14.5 7.5 14.5C3.63401 14.5 0.5 11.366 0.5 7.5C0.5 3.63401 3.63401 0.5 7.5 0.5C11.366 0.5 14.5 3.63401 14.5 7.5ZM16.2068 14.7926C16.402 14.9878 16.402 15.3044 16.2068 15.4997C16.0115 15.6949 15.6949 15.6949 15.4997 15.4997L12.5 12.5L13.2071 11.7929L16.2068 14.7926Z" stroke="#A6A6A6"/>
                    </svg>
                    <input id="book-search" type="search" name="q" value="<?= htmlspecialchars($searchTerm, ENT_QUOTES, 'UTF-8') ?>" placeholder="Rechercher un livre">
                    <button class="visually-hidden" type="submit">Rechercher</button>
                </form>
            </div>
        </section>

        <section class="catalogue section-wrap catalogue-results" aria-label="Résultats du catalogue">
            <?php if ($searchTerm !== ''): ?>
                <div class="section-heading">
                    <h2>Résultats de recherche</h2>
                    <a class="text-link" href="index.php?page=livres">Effacer la recherche <span aria-hidden="true">×</span></a>
                </div>
            <?php endif; ?>

            <?php if ($livres === []): ?>
                <p class="empty-results">Aucun livre ne correspond à « <?= htmlspecialchars($searchTerm, ENT_QUOTES, 'UTF-8') ?> ».</p>
            <?php else: ?>
                <div class="book-grid">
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
                                        <p class="book-seller">Proposé par <?= htmlspecialchars($livre->getSellerPseudo(), ENT_QUOTES, 'UTF-8') ?></p>
                                    </div>
                                    <span class="available">Disponible</span>
                                </div>
                            </article>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>
    </main>

    <?php require __DIR__ . '/../partials/footer.php'; ?>
</body>
</html>
