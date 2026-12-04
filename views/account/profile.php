<!doctype html>
<html lang="fr">
<?php
$pageDescription = 'Gérez votre profil et votre bibliothèque TomTroc.';
$memberSince = $user->getCreatedAt() !== null
    ? (new DateTimeImmutable($user->getCreatedAt()))->format('d/m/Y')
    : null;
require __DIR__ . '/../partials/head.php';
?>
<body class="account-page">
    <?php require __DIR__ . '/../partials/header.php'; ?>

    <main class="account-main">
        <div class="account-heading">
            <div>
                <p class="eyebrow">Espace lecteur</p>
                <h1>Mon compte</h1>
                <?php if ($memberSince !== null): ?>
                    <p class="account-member-since">Membre depuis le <?= htmlspecialchars($memberSince, ENT_QUOTES, 'UTF-8') ?></p>
                <?php endif; ?>
            </div>
            <a class="text-link" href="index.php?page=profil&amp;id=<?= $user->getId() ?>">Voir mon profil public <span aria-hidden="true">→</span></a>
        </div>

        <?php if ($flashMessage !== null): ?>
            <p class="form-success account-flash" role="status"><?= htmlspecialchars($flashMessage, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>

        <div class="account-layout">
            <section class="account-card" aria-labelledby="profile-settings-title">
                <p class="eyebrow">Mes informations</p>
                <h2 id="profile-settings-title">Mon profil</h2>

                <?php if ($profileErrors !== []): ?>
                    <ul class="form-errors" role="alert">
                        <?php foreach ($profileErrors as $error): ?>
                            <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>

                <form class="auth-form account-form" action="index.php?page=compte" method="post">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">

                    <label for="account-pseudo">Pseudo</label>
                    <input id="account-pseudo" name="pseudo" type="text" autocomplete="username" minlength="2" maxlength="80" value="<?= htmlspecialchars($profileValues['pseudo'], ENT_QUOTES, 'UTF-8') ?>" required>

                    <label for="account-email">Adresse e-mail</label>
                    <input id="account-email" name="email" type="email" autocomplete="email" maxlength="190" value="<?= htmlspecialchars($profileValues['email'], ENT_QUOTES, 'UTF-8') ?>" required>

                    <p class="account-password-note">Laisse les champs suivants vides si tu ne souhaites pas changer de mot de passe.</p>

                    <label for="new-password">Nouveau mot de passe</label>
                    <input id="new-password" name="new_password" type="password" autocomplete="new-password" minlength="8" placeholder="8 caractères minimum">

                    <label for="new-password-confirmation">Confirmer le nouveau mot de passe</label>
                    <input id="new-password-confirmation" name="new_password_confirmation" type="password" autocomplete="new-password" minlength="8">

                    <button class="button button-green auth-submit" type="submit">Enregistrer mon profil</button>
                </form>

                <section class="account-delete" aria-labelledby="delete-account-title">
                    <h3 id="delete-account-title">Supprimer mon compte</h3>
                    <p>Cette action supprimera ton profil et les livres que tu as proposés.</p>
                    <form action="index.php?page=supprimer-compte" method="post">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                        <button class="button account-delete-button" type="submit">Supprimer définitivement mon compte</button>
                    </form>
                </section>
            </section>

            <section class="library-card" aria-labelledby="my-library-title">
                <div class="library-heading">
                    <div>
                        <p class="eyebrow">Mes livres</p>
                        <h2 id="my-library-title">Ma bibliothèque</h2>
                    </div>
                    <span class="library-count"><?= count($books) ?> livre<?= count($books) > 1 ? 's' : '' ?></span>
                </div>

                <div class="add-book-panel">
                    <h3>Ajouter un livre</h3>
                    <?php if ($bookErrors !== []): ?>
                        <ul class="form-errors" role="alert">
                            <?php foreach ($bookErrors as $error): ?>
                                <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>

                    <form class="auth-form book-create-form" action="index.php?page=ajouter-livre" method="post" enctype="multipart/form-data">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">

                        <label for="new-book-title">Titre</label>
                        <input id="new-book-title" name="title" type="text" maxlength="180" value="<?= htmlspecialchars($bookValues['title'], ENT_QUOTES, 'UTF-8') ?>" required>

                        <label for="new-book-author">Auteur</label>
                        <input id="new-book-author" name="author" type="text" maxlength="160" value="<?= htmlspecialchars($bookValues['author'], ENT_QUOTES, 'UTF-8') ?>" required>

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

                        <button class="button button-green auth-submit" type="submit">Ajouter à ma bibliothèque</button>
                    </form>
                </div>

                <div class="my-books-list">
                    <h3>Les livres de ma bibliothèque</h3>
                    <?php if ($books === []): ?>
                        <p class="conversation-empty">Ta bibliothèque est vide. Ajoute ton premier livre avec le formulaire ci-dessus.</p>
                    <?php else: ?>
                        <?php foreach ($books as $book): ?>
                            <article class="my-book-item">
                                <a class="my-book-cover" href="index.php?page=livre&amp;id=<?= $book->getId() ?>" aria-label="Voir <?= htmlspecialchars($book->getTitle(), ENT_QUOTES, 'UTF-8') ?>">
                                    <?php if ($book->getImagePath() !== null): ?>
                                        <img src="<?= htmlspecialchars($book->getImagePath(), ENT_QUOTES, 'UTF-8') ?>" alt="">
                                    <?php else: ?>
                                        <span><?= htmlspecialchars($book->getTitle(), ENT_QUOTES, 'UTF-8') ?></span>
                                    <?php endif; ?>
                                </a>
                                <div class="my-book-details">
                                    <a class="my-book-title" href="index.php?page=livre&amp;id=<?= $book->getId() ?>"><?= htmlspecialchars($book->getTitle(), ENT_QUOTES, 'UTF-8') ?></a>
                                    <p><?= htmlspecialchars($book->getAuthor(), ENT_QUOTES, 'UTF-8') ?></p>
                                    <span class="book-status book-status-<?= htmlspecialchars($book->getStatus(), ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($bookStatusOptions[$book->getStatus()] ?? 'Indisponible', ENT_QUOTES, 'UTF-8') ?></span>
                                    <div class="my-book-actions">
                                        <a href="index.php?page=modifier-livre&amp;id=<?= $book->getId() ?>">Modifier</a>
                                        <form action="index.php?page=supprimer-livre" method="post" onsubmit="return confirm('Supprimer ce livre de ta bibliothèque ?');">
                                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                                            <input type="hidden" name="book_id" value="<?= $book->getId() ?>">
                                            <button type="submit">Supprimer</button>
                                        </form>
                                    </div>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </section>
        </div>
    </main>

    <?php require __DIR__ . '/../partials/footer.php'; ?>
</body>
</html>
