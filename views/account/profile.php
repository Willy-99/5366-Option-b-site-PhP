<!doctype html>
<html lang="fr">
<?php
$pageDescription = 'Gérez votre profil et votre bibliothèque TomTroc.';
$memberSince = $user->getCreatedAt() !== null
    ? (new DateTimeImmutable($user->getCreatedAt()))->format('d/m/Y')
    : 'Date indisponible';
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
                        <label class="avatar-modify-button" for="account-avatar-file">Modifier</label>
                        <input id="account-avatar-file" class="visually-hidden" name="avatar" type="file" accept=".jpg,.jpeg,.png,.gif,.webp,image/jpeg,image/png,image/gif,image/webp" onchange="this.form.submit()">
                    </form>
                </div>

                <hr class="account-divider">

                <div class="account-profile-summary">
                    <h1><?= htmlspecialchars($user->getPseudo(), ENT_QUOTES, 'UTF-8') ?></h1>
                    <p class="account-joined">Membre depuis le <?= htmlspecialchars($memberSince, ENT_QUOTES, 'UTF-8') ?></p>
                    <p class="account-library-label">Bibliothèque</p>
                    <p class="account-library-count"><?= count($books) ?> livre<?= count($books) > 1 ? 's' : '' ?></p>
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
