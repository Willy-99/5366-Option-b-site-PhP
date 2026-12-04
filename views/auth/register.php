<!doctype html>
<html lang="fr">
<?php
$pageDescription = 'Créez votre compte TomTroc pour partager vos livres.';
require __DIR__ . '/../partials/head.php';
?>
<body class="auth-page">
    <?php require __DIR__ . '/../partials/header.php'; ?>

    <main class="auth-main">
        <section class="auth-card auth-card-register" aria-labelledby="auth-title">
            <div class="auth-form-wrap">
                <p class="eyebrow">Bienvenue chez TomTroc</p>
                <h1 id="auth-title">Créer un compte</h1>
                <p class="auth-intro">Quelques informations suffisent pour commencer.</p>

                <?php if ($errors !== []): ?>
                    <ul class="form-errors" role="alert">
                        <?php foreach ($errors as $error): ?>
                            <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>

                <form class="auth-form" action="index.php?page=inscription" method="post">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                    <label for="username">Pseudo</label>
                    <input id="username" name="pseudo" type="text" autocomplete="username" placeholder="Votre pseudo" value="<?= htmlspecialchars($formValues['pseudo'], ENT_QUOTES, 'UTF-8') ?>" minlength="2" maxlength="80" required>

                    <label for="email">Adresse e-mail</label>
                    <input id="email" name="email" type="email" autocomplete="email" placeholder="vous@exemple.fr" value="<?= htmlspecialchars($formValues['email'], ENT_QUOTES, 'UTF-8') ?>" maxlength="190" required>

                    <label for="password">Mot de passe</label>
                    <input id="password" name="password" type="password" autocomplete="new-password" placeholder="8 caractères minimum" minlength="8" required>

                    <label for="password-confirmation">Confirmer le mot de passe</label>
                    <input id="password-confirmation" name="password_confirmation" type="password" autocomplete="new-password" placeholder="Saisir à nouveau le mot de passe" minlength="8" required>

                    <button class="button button-green auth-submit" type="submit">Créer mon compte <span aria-hidden="true">→</span></button>
                </form>

                <p class="auth-quote-below">Les histoires se partagent mieux à plusieurs.</p>
                <p class="auth-switch">Déjà membre ? <a href="index.php?page=connexion">Se connecter</a></p>
            </div>

            <div class="auth-photo">
                <img src="public/images/bibliotheque-inscription.jpg" alt="Intérieur lumineux d’une bibliothèque avec des étagères et des fauteuils">
                <a class="image-credit" href="https://unsplash.com/photos/a-library-interior-with-bookshelves-and-chairs-tR5lEkWTkg8" target="_blank" rel="noopener noreferrer">Photo : Brooke Balentine / Unsplash</a>
            </div>
        </section>
    </main>

    <footer class="auth-footer"><a href="index.php">TomTroc</a><span>Les belles histoires se partagent.</span></footer>
</body>
</html>
