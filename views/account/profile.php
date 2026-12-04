<!doctype html>
<html lang="fr">
<?php
$pageDescription = 'Consultez et modifiez les informations de votre compte TomTroc.';
$memberSince = $user->getCreatedAt() !== null
    ? (new DateTimeImmutable($user->getCreatedAt()))->format('d/m/Y')
    : null;
require __DIR__ . '/../partials/head.php';
?>
<body class="account-page">
    <?php require __DIR__ . '/../partials/header.php'; ?>

    <main class="account-main">
        <section class="account-card" aria-labelledby="account-title">
            <p class="eyebrow">Espace lecteur</p>
            <h1 id="account-title">Mon compte</h1>

            <?php if ($memberSince !== null): ?>
                <p class="account-member-since">Membre depuis le <?= htmlspecialchars($memberSince, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>

            <?php if ($flashMessage !== null): ?>
                <p class="form-success" role="status"><?= htmlspecialchars($flashMessage, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>

            <?php if ($errors !== []): ?>
                <ul class="form-errors" role="alert">
                    <?php foreach ($errors as $error): ?>
                        <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>

            <form class="auth-form account-form" action="index.php?page=compte" method="post">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">

                <label for="account-pseudo">Pseudo</label>
                <input id="account-pseudo" name="pseudo" type="text" autocomplete="username" minlength="2" maxlength="80" value="<?= htmlspecialchars($formValues['pseudo'], ENT_QUOTES, 'UTF-8') ?>" required>

                <label for="account-email">Adresse e-mail</label>
                <input id="account-email" name="email" type="email" autocomplete="email" maxlength="190" value="<?= htmlspecialchars($formValues['email'], ENT_QUOTES, 'UTF-8') ?>" required>

                <p class="account-password-note">Laisse les champs suivants vides si tu ne souhaites pas changer de mot de passe.</p>

                <label for="new-password">Nouveau mot de passe</label>
                <input id="new-password" name="new_password" type="password" autocomplete="new-password" minlength="8" placeholder="8 caractères minimum">

                <label for="new-password-confirmation">Confirmer le nouveau mot de passe</label>
                <input id="new-password-confirmation" name="new_password_confirmation" type="password" autocomplete="new-password" minlength="8">

                <button class="button button-green auth-submit" type="submit">Enregistrer les modifications</button>
            </form>

            <section class="account-delete" aria-labelledby="delete-account-title">
                <h2 id="delete-account-title">Supprimer mon compte</h2>
                <p>Cette action supprimera ton compte et les livres que tu as proposés.</p>
                <form action="index.php?page=supprimer-compte" method="post">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                    <button class="button account-delete-button" type="submit">Supprimer définitivement mon compte</button>
                </form>
            </section>
        </section>
    </main>

    <?php require __DIR__ . '/../partials/footer.php'; ?>
</body>
</html>
