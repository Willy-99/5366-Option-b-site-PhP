<!doctype html>
<html lang="fr">
<?php
$pageDescription = 'Connectez-vous à votre compte TomTroc.';
require __DIR__ . '/../partials/head.php';
?>
<body class="auth-page auth-login-page">
    <?php require __DIR__ . '/../partials/header.php'; ?>

    <main class="auth-main">
        <section class="auth-card auth-card-login" aria-labelledby="auth-title">
            <div class="auth-form-wrap">

                <h1 id="auth-title">Connexion</h1>

                <?php if ($errors !== []): ?>
                    <ul class="form-errors" role="alert">
                        <?php foreach ($errors as $error): ?>
                            <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>

                <form class="auth-form" action="index.php?page=connexion" method="post">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                    <div class="auth-field">
                        <label for="email">Adresse email</label>
                        <input id="email" name="email" type="email" autocomplete="email" value="<?= htmlspecialchars($formValues['email'], ENT_QUOTES, 'UTF-8') ?>" required>
                    </div>
                    <div class="auth-field">
                        <label for="password">Mot de passe</label>
                        <input id="password" name="password" type="password" autocomplete="current-password" required>
                    </div>

                    <button class="button button-green auth-submit" type="submit">Se connecter <span aria-hidden="true">→</span></button>
                </form>

                <p class="auth-switch">Pas encore de compte ? <a href="index.php?page=inscription">Créer un compte</a></p>
            </div>

            <div class="auth-photo">
                <img src="public/images/marialaura-gionfriddo-50G3FvyQxX0-unsplash 1.jpeg" alt="Une lectrice découvre un livre dans une bibliothèque">
            </div>
        </section>
    </main>

    <?php require __DIR__ . '/../partials/footer.php'; ?>
</body>
</html>
