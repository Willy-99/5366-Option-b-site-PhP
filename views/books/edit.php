<!doctype html>
<html lang="fr">
<?php
$pageDescription = 'Modifiez les informations d’un livre proposé sur TomTroc.';
require __DIR__ . '/../partials/head.php';
?>
<body class="account-page">
    <?php require __DIR__ . '/../partials/header.php'; ?>

    <main class="book-edit-page section-wrap">
        <a class="text-link" href="index.php?page=compte">← Retour à ma bibliothèque</a>
        <section class="account-card book-edit-card" aria-labelledby="edit-book-title">
            <p class="eyebrow">Ma bibliothèque</p>
            <h1 id="edit-book-title">Modifier un livre</h1>

            <?php if ($errors !== []): ?>
                <ul class="form-errors" role="alert">
                    <?php foreach ($errors as $error): ?>
                        <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>

            <form class="auth-form book-edit-form" action="index.php?page=modifier-livre&amp;id=<?= $livre->getId() ?>" method="post" enctype="multipart/form-data">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">

                <label for="book-title">Titre</label>
                <input id="book-title" name="title" type="text" maxlength="180" value="<?= htmlspecialchars($formValues['title'], ENT_QUOTES, 'UTF-8') ?>" required>

                <label for="book-author">Auteur</label>
                <input id="book-author" name="author" type="text" maxlength="160" value="<?= htmlspecialchars($formValues['author'], ENT_QUOTES, 'UTF-8') ?>" required>

                <?php if ($livre->getImagePath() !== null): ?>
                    <p class="current-image-label">Image actuelle</p>
                    <img class="current-book-image" src="<?= htmlspecialchars($livre->getImagePath(), ENT_QUOTES, 'UTF-8') ?>" alt="Couverture actuelle de <?= htmlspecialchars($livre->getTitle(), ENT_QUOTES, 'UTF-8') ?>">
                <?php endif; ?>
                <label for="book-image">Remplacer l’image</label>
                <input id="book-image" name="image" type="file" accept=".jpg,.jpeg,.png,.gif,.webp,image/jpeg,image/png,image/gif,image/webp">
                <p class="field-help">Laisse ce champ vide pour conserver l’image actuelle. JPG, PNG, GIF ou WebP, 5 Mo maximum.</p>

                <label for="book-description">Description</label>
                <textarea id="book-description" name="description" rows="7" maxlength="16000"><?= htmlspecialchars($formValues['description'], ENT_QUOTES, 'UTF-8') ?></textarea>

                <label for="book-status">Disponibilité</label>
                <select id="book-status" name="status">
                    <?php foreach ($bookStatusOptions as $status => $label): ?>
                        <option value="<?= htmlspecialchars($status, ENT_QUOTES, 'UTF-8') ?>" <?= $formValues['status'] === $status ? 'selected' : '' ?>><?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?></option>
                    <?php endforeach; ?>
                </select>

                <button class="button button-green auth-submit" type="submit">Enregistrer les modifications</button>
            </form>
        </section>
    </main>

    <?php require __DIR__ . '/../partials/footer.php'; ?>
</body>
</html>
