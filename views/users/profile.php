<!doctype html>
<html lang="fr">
<?php
$pageDescription = 'Découvrez le profil public de ' . $user->getPseudo() . ' et les livres proposés.';
$memberSince = $user->getCreatedAt() !== null
    ? (new DateTimeImmutable($user->getCreatedAt()))->format('d/m/Y')
    : null;
require __DIR__ . '/../partials/head.php';
?>
<body>
    <?php require __DIR__ . '/../partials/header.php'; ?>

    <main class="public-profile-page">
        <section class="public-profile-heading">
            <div class="public-profile-avatar">
                <?php if ($user->getAvatarPath() !== null): ?>
                    <img src="<?= htmlspecialchars($user->getAvatarPath(), ENT_QUOTES, 'UTF-8') ?>" alt="">
                <?php else: ?>
                    <span aria-hidden="true"><?= htmlspecialchars(strtoupper(substr($user->getPseudo(), 0, 1)), ENT_QUOTES, 'UTF-8') ?></span>
                <?php endif; ?>
            </div>
            <div>
                <p class="eyebrow">Profil lecteur</p>
                <h1><?= htmlspecialchars($user->getPseudo(), ENT_QUOTES, 'UTF-8') ?></h1>
                <?php if ($memberSince !== null): ?>
                    <p>Membre depuis le <?= htmlspecialchars($memberSince, ENT_QUOTES, 'UTF-8') ?></p>
                <?php endif; ?>
            </div>
            <?php if ($isOwnProfile): ?>
                <a class="button button-light" href="index.php?page=compte">Modifier mon profil</a>
            <?php endif; ?>
        </section>

        <section class="public-profile-books section-wrap">
            <div class="section-heading">
                <h2>La bibliothèque de <?= htmlspecialchars($user->getPseudo(), ENT_QUOTES, 'UTF-8') ?></h2>
                <span><?= count($books) ?> livre<?= count($books) > 1 ? 's' : '' ?></span>
            </div>

            <?php if ($books === []): ?>
                <p class="empty-results">Aucun livre disponible pour le moment.</p>
            <?php else: ?>
                <div class="book-grid">
                    <?php foreach ($books as $book): ?>
                        <a class="book-card-link" href="index.php?page=livre&amp;id=<?= $book->getId() ?>" aria-label="Voir le détail de <?= htmlspecialchars($book->getTitle(), ENT_QUOTES, 'UTF-8') ?>">
                            <article class="book-card">
                                <div class="cover cover-<?= htmlspecialchars($book->getCoverColor(), ENT_QUOTES, 'UTF-8') ?>">
                                    <?php if ($book->getImagePath() !== null): ?>
                                        <img class="cover-image" src="<?= htmlspecialchars($book->getImagePath(), ENT_QUOTES, 'UTF-8') ?>" alt="Couverture du livre <?= htmlspecialchars($book->getTitle(), ENT_QUOTES, 'UTF-8') ?>" loading="lazy">
                                    <?php else: ?>
                                        <span class="cover-label"><?= htmlspecialchars($book->getGenre(), ENT_QUOTES, 'UTF-8') ?></span>
                                        <span class="cover-title"><?= htmlspecialchars($book->getTitle(), ENT_QUOTES, 'UTF-8') ?></span>
                                        <span class="cover-author"><?= htmlspecialchars($book->getAuthor(), ENT_QUOTES, 'UTF-8') ?></span>
                                    <?php endif; ?>
                                </div>
                                <div class="book-info">
                                    <div>
                                        <h3><?= htmlspecialchars($book->getTitle(), ENT_QUOTES, 'UTF-8') ?></h3>
                                        <p><?= htmlspecialchars($book->getAuthor(), ENT_QUOTES, 'UTF-8') ?></p>
                                    </div>
                                    <span class="book-status book-status-<?= htmlspecialchars($book->getStatus(), ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($bookStatusOptions[$book->getStatus()] ?? 'Indisponible', ENT_QUOTES, 'UTF-8') ?></span>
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
