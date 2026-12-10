<!doctype html>
<html lang="fr">
<?php
$pageDescription = 'Créez votre compte TomTroc pour partager vos livres.';
require __DIR__ . '/../partials/head.php';
?>
<body class="auth-page auth-register-page">
    <?php require __DIR__ . '/../partials/header.php'; ?>

    <main class="auth-main">
        <section class="auth-card auth-card-register" aria-labelledby="auth-title">
            <div class="auth-form-wrap">

                <h1 id="auth-title">Inscription</h1>

                <?php if ($errors !== []): ?>
                    <ul class="form-errors" role="alert">
                        <?php foreach ($errors as $error): ?>
                            <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>

                <form class="auth-form" action="index.php?page=inscription" method="post">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                    <div class="auth-field">
                        <label for="username">Pseudo</label>
                        <input id="username" name="pseudo" type="text" autocomplete="username" value="<?= htmlspecialchars($formValues['pseudo'], ENT_QUOTES, 'UTF-8') ?>" minlength="2" maxlength="80" required>
                    </div>

                    <div class="auth-field">
                        <label for="email">Adresse e-mail</label>
                        <input id="email" name="email" type="email" autocomplete="email" value="<?= htmlspecialchars($formValues['email'], ENT_QUOTES, 'UTF-8') ?>" maxlength="190" required>
                    </div>

                    <div class="auth-field">
                        <label for="password">Mot de passe</label>
                        <input id="password" name="password" type="password" autocomplete="new-password" minlength="8" required>
                    </div>

                    <button class="button button-green auth-submit" type="submit">S'inscrire <span aria-hidden="true">→</span></button>
                </form>

                <p class="auth-switch">Déjà inscrit ? <a href="index.php?page=connexion">Connectez-vous</a></p>
            </div>

            <div class="auth-photo">
                <img src="public/images/marialaura-gionfriddo-50G3FvyQxX0-unsplash 1.jpeg" alt="Une lectrice découvre un livre dans une bibliothèque">
            </div>
        </section>
    </main>

    <?php require __DIR__ . '/../partials/footer.php'; ?>
</body>
</html>
