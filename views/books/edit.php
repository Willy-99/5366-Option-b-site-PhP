<!doctype html>
<html lang="fr">
<?php
$pageDescription = 'Modifiez les informations d’un livre proposé sur TomTroc.';
require __DIR__ . '/../partials/head.php';
?>
<body class="account-page">
    <?php require __DIR__ . '/../partials/header.php'; ?>

    <main class="book-edit-page">
        <a class="book-edit-back-link" href="index.php?page=compte">← Retour</a>
        <h1 class="book-edit-page-title" id="edit-book-title">Modifier les<br class="book-edit-title-break"> informations</h1>

        <div class="account-card book-edit-card">

            <?php if ($errors !== []) : ?>
                <ul class="form-errors book-edit-errors" role="alert">
                    <?php foreach ($errors as $error) : ?>
                        <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>

            <form id="book-edit-form" class="book-edit-form" action="index.php?page=modifier-livre&amp;id=<?= $livre->getId() ?>" method="post" enctype="multipart/form-data">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">

                <div class="book-edit-fields">
                    <div class="book-edit-field">
                        <label for="book-title">Titre</label>
                        <input id="book-title" name="title" type="text" maxlength="180" value="<?= htmlspecialchars($formValues['title'], ENT_QUOTES, 'UTF-8') ?>" required>
                    </div>

                    <div class="book-edit-field">
                        <label for="book-author">Auteur</label>
                        <input id="book-author" name="author" type="text" maxlength="160" value="<?= htmlspecialchars($formValues['author'], ENT_QUOTES, 'UTF-8') ?>" required>
                    </div>

                    <div class="book-edit-field book-edit-comment-field">
                        <label for="book-description">Commentaire</label>
                        <textarea id="book-description" name="description" maxlength="16000"><?= htmlspecialchars($formValues['description'], ENT_QUOTES, 'UTF-8') ?></textarea>
                    </div>

                    <div class="book-edit-field">
                        <label for="book-status">Disponibilité</label>
                        <select id="book-status" name="status">
                            <?php foreach ($bookStatusOptions as $status => $label) : ?>
                                <option value="<?= htmlspecialchars($status, ENT_QUOTES, 'UTF-8') ?>" <?= $formValues['status'] === $status ? 'selected' : '' ?>><?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <button class="button button-green book-edit-submit" type="submit">Valider</button>
                </div>

                <div class="book-edit-photo-panel">
                    <label class="book-edit-photo-label" for="book-image">Photo</label>
                    <?php if ($livre->getImagePath() !== null) : ?>
                        <img class="current-book-image" src="<?= htmlspecialchars(str_replace(' ', '%20', $livre->getImagePath()), ENT_QUOTES, 'UTF-8') ?>" alt="Couverture actuelle de <?= htmlspecialchars($livre->getTitle(), ENT_QUOTES, 'UTF-8') ?>">
                    <?php else : ?>
                        <div class="book-edit-photo-empty" aria-label="Aucune photo pour ce livre">Aucune photo</div>
                    <?php endif; ?>
                    <label class="book-edit-photo-link" for="book-image">Modifier la photo</label>
                    <input id="book-image" class="visually-hidden" name="image" type="file" accept=".jpg,.jpeg,.png,.gif,.webp,image/jpeg,image/png,image/gif,image/webp">
                </div>
            </form>
        </div>
    </main>

    <?php require __DIR__ . '/../partials/footer.php'; ?>
</body>
</html>
