<div class="library-tools">
    <details class="library-tool" <?= $bookErrors !== [] ? 'open' : '' ?>>
        <summary class="library-tool-toggle" aria-label="Ajouter un livre" title="Ajouter un livre">+</summary>
        <form class="library-tool-form" action="index.php?page=ajouter-livre" method="post" enctype="multipart/form-data">
            <h2>Ajouter un livre</h2>
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">

            <label for="new-book-title">Titre</label>
            <input id="new-book-title" name="title" maxlength="180" required value="<?= htmlspecialchars($bookValues['title'], ENT_QUOTES, 'UTF-8') ?>">

            <label for="new-book-author">Auteur</label>
            <input id="new-book-author" name="author" maxlength="160" required value="<?= htmlspecialchars($bookValues['author'], ENT_QUOTES, 'UTF-8') ?>">

            <label for="new-book-description">Description</label>
            <textarea id="new-book-description" name="description" maxlength="16000"><?= htmlspecialchars($bookValues['description'], ENT_QUOTES, 'UTF-8') ?></textarea>

            <label for="new-book-status">Disponibilité</label>
            <select id="new-book-status" name="status">
                <?php foreach ($bookStatusOptions as $status => $label) : ?>
                    <option value="<?= htmlspecialchars($status, ENT_QUOTES, 'UTF-8') ?>" <?= $bookValues['status'] === $status ? 'selected' : '' ?>><?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?></option>
                <?php endforeach; ?>
            </select>

            <label for="new-book-image">Photo</label>
            <input id="new-book-image" name="image" type="file" accept=".jpg,.jpeg,.png,.gif,.webp,image/jpeg,image/png,image/gif,image/webp">

            <button class="button button-green" type="submit">Ajouter le livre</button>
        </form>
    </details>

    <?php if ($books !== []) : ?>
        <details class="library-tool">
            <summary class="library-tool-toggle" aria-label="Supprimer un livre" title="Supprimer un livre">−</summary>
            <form class="library-tool-form" action="index.php?page=supprimer-livre" method="post" onsubmit="return confirm('Supprimer ce livre de ta bibliothèque ?');">
                <h2>Supprimer un livre</h2>
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                <label for="remove-book-id">Livre à supprimer</label>
                <select id="remove-book-id" name="book_id" required>
                    <option value="">Choisir un livre</option>
                    <?php foreach ($books as $book) : ?>
                        <option value="<?= $book->getId() ?>"><?= htmlspecialchars($book->getTitle(), ENT_QUOTES, 'UTF-8') ?></option>
                    <?php endforeach; ?>
                </select>
                <button class="button button-green" type="submit">Supprimer le livre</button>
            </form>
        </details>
    <?php else : ?>
        <span class="library-tool-disabled" aria-label="Aucun livre à supprimer" title="Aucun livre à supprimer">−</span>
    <?php endif; ?>
</div>
