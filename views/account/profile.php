<!doctype html>
<html lang="fr">
<?php
$pageDescription = 'Gérez votre profil et votre bibliothèque TomTroc.';
$memberSince = 'aujourd’hui';
if ($user->getCreatedAt() !== null) {
    $createdAt = new DateTimeImmutable($user->getCreatedAt());
    $age = $createdAt->diff(new DateTimeImmutable('today'));

    if ($age->y > 0) {
        $memberSince = $age->y . ' an' . ($age->y > 1 ? 's' : '');
    } else {
        $days = (int) $age->format('%a');
        $memberSince = $days === 0
            ? 'aujourd’hui'
            : $days . ' jour' . ($days > 1 ? 's' : '');
    }
}
require __DIR__ . '/../partials/head.php';
?>
<body class="account-page">
    <?php require __DIR__ . '/../partials/header.php'; ?>

    <main class="account-main">
        <?php if ($flashMessage !== null): ?>
            <p class="<?= htmlspecialchars($flashClass, ENT_QUOTES, 'UTF-8') ?> account-flash" role="status"><?= htmlspecialchars($flashMessage, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>

        <div class="account-layout">
            <section class="account-card account-identity-card" aria-label="Mon profil public">
                <div class="account-avatar-area">
                    <div class="account-avatar-frame">
                        <?php if ($user->getAvatarPath() !== null): ?>
                            <img class="account-avatar" src="<?= htmlspecialchars($user->getAvatarPath(), ENT_QUOTES, 'UTF-8') ?>" alt="Photo de profil de <?= htmlspecialchars($user->getPseudo(), ENT_QUOTES, 'UTF-8') ?>">
                        <?php else: ?>
                            <span class="account-avatar-fallback" aria-hidden="true"><?= htmlspecialchars(strtoupper(substr($user->getPseudo(), 0, 1)), ENT_QUOTES, 'UTF-8') ?></span>
                        <?php endif; ?>
                    </div>
                    <form class="avatar-edit-form" action="index.php?page=modifier-avatar" method="post" enctype="multipart/form-data">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                        <label class="avatar-modify-button" for="account-avatar-file">modifier</label>
                        <input id="account-avatar-file" class="visually-hidden" name="avatar" type="file" accept=".jpg,.jpeg,.png,.gif,.webp,image/jpeg,image/png,image/gif,image/webp" onchange="this.form.submit()">
                    </form>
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
                    <a class="account-public-link" href="index.php?page=profil&amp;id=<?= $user->getId() ?>">Voir mon profil public</a>
                </div>
            </section>

            <section class="account-card account-personal-card" aria-labelledby="personal-info-title">
                <h2 id="personal-info-title">Vos informations personnelles</h2>

                <?php if ($profileErrors !== []): ?>
                    <ul class="form-errors" role="alert">
                        <?php foreach ($profileErrors as $error): ?>
                            <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>

                <form class="account-personal-form" action="index.php?page=compte" method="post">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">

                    <label for="account-email">Adresse email</label>
                    <input id="account-email" name="email" type="email" autocomplete="email" maxlength="190" placeholder="adresseexemple@mail.com" value="<?= htmlspecialchars($profileValues['email'], ENT_QUOTES, 'UTF-8') ?>" required>

                    <label for="account-password">Mot de passe</label>
                    <input id="account-password" name="new_password" type="password" autocomplete="new-password" minlength="8" placeholder="••••••••">

                    <label for="account-pseudo">Pseudo</label>
                    <input id="account-pseudo" name="pseudo" type="text" autocomplete="username" minlength="2" maxlength="80" placeholder="pseudoexemple" value="<?= htmlspecialchars($profileValues['pseudo'], ENT_QUOTES, 'UTF-8') ?>" required>

                    <button class="button button-green account-save-button" type="submit">Enregistrer</button>
                </form>
            </section>
        </div>

        <section class="library-card account-library-card" aria-labelledby="my-library-title">
            <div class="library-heading">
                <div>
                    <p class="eyebrow">Vos livres</p>
                    <h2 id="my-library-title">Ma bibliothèque</h2>
                </div>
                <a class="button button-green add-book-button" href="#add-book-form">Ajouter un livre <span aria-hidden="true">+</span></a>
            </div>

            <?php if ($bookErrors !== []): ?>
                <ul class="form-errors library-errors" role="alert">
                    <?php foreach ($bookErrors as $error): ?>
                        <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>

            <div class="library-table-wrap">
                <table class="library-table">
                    <thead>
                        <tr>
                            <th scope="col">Photo</th>
                            <th scope="col">Titre</th>
                            <th scope="col">Auteur</th>
                            <th scope="col">Description</th>
                            <th scope="col">Disponibilité</th>
                            <th scope="col">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($books === []): ?>
                            <tr><td class="library-empty" colspan="6">Ta bibliothèque est vide. Ajoute ton premier livre dans le formulaire ci-dessous.</td></tr>
                        <?php else: ?>
                            <?php foreach ($books as $book): ?>
                                <tr>
                                    <td>
                                        <?php if ($book->getImagePath() !== null): ?>
                                            <img class="library-book-photo" src="<?= htmlspecialchars($book->getImagePath(), ENT_QUOTES, 'UTF-8') ?>" alt="">
                                        <?php else: ?>
                                            <span class="library-book-photo library-book-photo-fallback" aria-label="Pas de photo">—</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><a class="library-book-title" href="index.php?page=livre&amp;id=<?= $book->getId() ?>"><?= htmlspecialchars($book->getTitle(), ENT_QUOTES, 'UTF-8') ?></a></td>
                                    <td><?= htmlspecialchars($book->getAuthor(), ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><p class="library-book-description"><?= htmlspecialchars($book->getDescription() ?: '—', ENT_QUOTES, 'UTF-8') ?></p></td>
                                    <td>
                                        <div class="availability-actions">
                                            <form action="index.php?page=changer-disponibilite" method="post">
                                                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                                                <input type="hidden" name="book_id" value="<?= $book->getId() ?>">
                                                <button class="availability-button availability-available <?= $book->getStatus() === 'available' ? 'is-selected' : '' ?>" name="status" value="available" type="submit">Disponible</button>
                                            </form>
                                            <form action="index.php?page=changer-disponibilite" method="post">
                                                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                                                <input type="hidden" name="book_id" value="<?= $book->getId() ?>">
                                                <button class="availability-button availability-unavailable <?= $book->getStatus() !== 'available' ? 'is-selected' : '' ?>" name="status" value="unavailable" type="submit">Non dispo.</button>
                                            </form>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="library-row-actions">
                                            <a href="index.php?page=modifier-livre&amp;id=<?= $book->getId() ?>">Éditer</a>
                                            <form action="index.php?page=supprimer-livre" method="post" onsubmit="return confirm('Supprimer ce livre de ta bibliothèque ?');">
                                                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                                                <input type="hidden" name="book_id" value="<?= $book->getId() ?>">
                                                <button type="submit">Supprimer</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <section class="account-card account-add-book-card" id="add-book-form" aria-labelledby="add-book-title">
            <p class="eyebrow">Nouvelle histoire à partager</p>
            <h2 id="add-book-title">Ajouter un livre à ma bibliothèque</h2>
            <form class="account-book-form" action="index.php?page=ajouter-livre" method="post" enctype="multipart/form-data">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                <div class="book-form-grid">
                    <div>
                        <label for="new-book-title">Titre</label>
                        <input id="new-book-title" name="title" type="text" maxlength="180" value="<?= htmlspecialchars($bookValues['title'], ENT_QUOTES, 'UTF-8') ?>" required>
                    </div>
                    <div>
                        <label for="new-book-author">Auteur</label>
                        <input id="new-book-author" name="author" type="text" maxlength="160" value="<?= htmlspecialchars($bookValues['author'], ENT_QUOTES, 'UTF-8') ?>" required>
                    </div>
                </div>
                <label for="new-book-image">Image du livre</label>
                <input id="new-book-image" name="image" type="file" accept=".jpg,.jpeg,.png,.gif,.webp,image/jpeg,image/png,image/gif,image/webp">
                <p class="field-help">JPG, PNG, GIF ou WebP, 5 Mo maximum.</p>
                <label for="new-book-description">Description</label>
                <textarea id="new-book-description" name="description" rows="5" maxlength="16000" placeholder="Présente ce livre et raconte ce qui le rend spécial…"><?= htmlspecialchars($bookValues['description'], ENT_QUOTES, 'UTF-8') ?></textarea>
                <label for="new-book-status">Disponibilité</label>
                <select id="new-book-status" name="status">
                    <?php foreach ($bookStatusOptions as $status => $label): ?>
                        <option value="<?= htmlspecialchars($status, ENT_QUOTES, 'UTF-8') ?>" <?= $bookValues['status'] === $status ? 'selected' : '' ?>><?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?></option>
                    <?php endforeach; ?>
                </select>
                <button class="button button-green account-save-button" type="submit">Ajouter à ma bibliothèque</button>
            </form>
        </section>
    </main>

    <?php require __DIR__ . '/../partials/footer.php'; ?>
</body>
</html>
