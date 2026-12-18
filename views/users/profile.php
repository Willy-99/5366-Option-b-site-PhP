<!doctype html>
<html lang="fr">
<?php
$pageDescription = 'Découvrez le profil public de ' . $user->getPseudo() . ' et les livres proposés.';
$memberSince = 'aujourd’hui';
if ($user->getCreatedAt() !== null) {
    $age = (new DateTimeImmutable($user->getCreatedAt()))->diff(new DateTimeImmutable('today'));

    if ($age->y > 0) {
        $memberSince = $age->y . ' an' . ($age->y > 1 ? 's' : '');
    } else {
        $days = (int) $age->format('%a');
        $memberSince = $days === 0
            ? 'aujourd’hui'
            : $days . ' jour' . ($days > 1 ? 's' : '');
    }
}require __DIR__ . '/../partials/head.php';
?>
<body>
    <?php require __DIR__ . '/../partials/header.php'; ?>

    <main class="public-profile-page">
        <div class="public-profile-layout">
        <section class="public-profile-heading" aria-label="Carte membre">
            <div class="public-profile-avatar">
                <?php if ($user->getAvatarPath() !== null) : ?>
                    <img src="<?= htmlspecialchars($user->getAvatarPath(), ENT_QUOTES, 'UTF-8') ?>" alt="">
                <?php else : ?>
                    <span aria-hidden="true"><?= htmlspecialchars(strtoupper(substr($user->getPseudo(), 0, 1)), ENT_QUOTES, 'UTF-8') ?></span>
                <?php endif; ?>
            </div>

            <hr class="account-divider">

            <div class="account-profile-summary">
                <h1><?= htmlspecialchars($user->getPseudo(), ENT_QUOTES, 'UTF-8') ?></h1>
                <p class="account-joined">Membre depuis <?= htmlspecialchars($memberSince, ENT_QUOTES, 'UTF-8') ?></p>
                <p class="account-library-label">Bibliothèque</p>
                <p class="account-library-count">
                    <svg width="11" height="14" viewBox="0 0 11 14" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <path d="M9.46556 0.160154L7.2112 0.00251429C6.65202 -0.0365878 6.16701 0.385024 6.12791 0.944207L5.32192 12.4705C5.28281 13.0296 5.70442 13.5147 6.26361 13.5538L8.51796 13.7114C9.07715 13.7505 9.56215 13.3289 9.60125 12.7697L10.4072 1.24345C10.4464 0.684262 10.0247 0.199256 9.46556 0.160154ZM6.84113 0.99408C6.85269 0.828798 6.99605 0.70418 7.16133 0.715737L9.41568 0.873377C9.58096 0.884935 9.70558 1.02829 9.69403 1.19357L8.88803 12.7198C8.87647 12.8851 8.73312 13.0097 8.56783 12.9982L6.31348 12.8405C6.1482 12.829 6.02358 12.6856 6.03514 12.5203L6.84113 0.99408Z" fill-rule="evenodd" clip-rule="evenodd" fill="#292929"/>
                        <path d="M3.27482 0.0648067H1.01496C0.454414 0.0648067 0 0.519224 0 1.07977V12.6342C0 13.1947 0.454416 13.6491 1.01496 13.6491H3.27482C3.83537 13.6491 4.28979 13.1947 4.28979 12.6342V1.07977C4.28979 0.519221 3.83537 0.0648067 3.27482 0.0648067ZM0.714965 1.07977C0.714965 0.914086 0.849279 0.779771 1.01496 0.779771H3.27482C3.44051 0.779771 3.57482 0.914086 3.57482 1.07977V12.6342C3.57482 12.7999 3.44051 12.9342 3.27482 12.9342H1.01496C0.849279 12.9342 0.714965 12.7999 0.714965 12.6342V1.07977Z" fill-rule="evenodd" clip-rule="evenodd" fill="#292929"/>
                    </svg>
                    <span><?= count($books) ?> livre<?= count($books) > 1 ? 's' : '' ?></span>
                </p>
            </div>

            <?php if ($isOwnProfile) : ?>
                <a class="button button-light public-profile-message-button" href="index.php?page=compte">Modifier mon profil</a>
            <?php else : ?>
                <a class="button button-light public-profile-message-button" href="index.php?page=messagerie&amp;destinataire_id=<?= $user->getId() ?>">Écrire un message</a>
            <?php endif; ?>
        </section>

        <section class="public-profile-books section-wrap" aria-labelledby="public-profile-books-title">
            <h2 class="visually-hidden" id="public-profile-books-title">Bibliothèque de <?= htmlspecialchars($user->getPseudo(), ENT_QUOTES, 'UTF-8') ?></h2>

            <?php if ($books === []) : ?>
                <p class="empty-results">Aucun livre disponible pour le moment.</p>
            <?php else : ?>
                <div class="public-profile-desktop-library">
                    <table class="public-profile-table">
                        <thead>
                            <tr>
                                <th scope="col">Photo</th>
                                <th scope="col">Titre</th>
                                <th scope="col">Auteur</th>
                                <th scope="col">Description</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($books as $book) : ?>
                                <tr>
                                    <td>
                                        <?php if ($book->getImagePath() !== null) : ?>
                                            <img class="public-profile-table-image" src="<?= htmlspecialchars(str_replace(' ', '%20', $book->getImagePath()), ENT_QUOTES, 'UTF-8') ?>" alt="">
                                        <?php else : ?>
                                            <span class="public-profile-table-image public-profile-table-image-fallback" aria-label="Pas de photo">—</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><a class="public-profile-table-title" href="index.php?page=livre&amp;id=<?= $book->getId() ?>"><?= htmlspecialchars($book->getTitle(), ENT_QUOTES, 'UTF-8') ?></a></td>
                                    <td><?= htmlspecialchars($book->getAuthor(), ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><p class="public-profile-table-description"><span class="public-profile-table-description-text"><?= htmlspecialchars($book->getDescription() ?: '—', ENT_QUOTES, 'UTF-8') ?></span></p></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <div class="public-profile-mobile-library">
                    <div class="book-grid">
                    <?php foreach ($books as $book) : ?>
                        <a class="book-card-link" href="index.php?page=livre&amp;id=<?= $book->getId() ?>" aria-label="Voir le détail de <?= htmlspecialchars($book->getTitle(), ENT_QUOTES, 'UTF-8') ?>">
                            <article class="book-card">
                                <div class="cover cover-<?= htmlspecialchars($book->getCoverColor(), ENT_QUOTES, 'UTF-8') ?>">
                                    <?php if ($book->getImagePath() !== null) : ?>
                                        <img class="cover-image" src="<?= htmlspecialchars(str_replace(' ', '%20', $book->getImagePath()), ENT_QUOTES, 'UTF-8') ?>" alt="Couverture du livre <?= htmlspecialchars($book->getTitle(), ENT_QUOTES, 'UTF-8') ?>" loading="lazy">
                                    <?php else : ?>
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
                                <p class="public-profile-book-description"><?= htmlspecialchars($book->getDescription() ?: '—', ENT_QUOTES, 'UTF-8') ?></p>
                            </article>
                        </a>
                    <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
        </section>
        </div>
    </main>

    <?php require __DIR__ . '/../partials/footer.php'; ?>
</body>
</html>
