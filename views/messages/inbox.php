<!doctype html>
<html lang="fr">
<?php
$pageDescription = 'Retrouvez vos conversations avec les lecteurs TomTroc.';
require __DIR__ . '/../partials/head.php';
$selectedId = $conversation?->getId() ?? -1;
$peerName = $conversation?->getOtherPseudo() ?? $recipient?->getPseudo();
$bookTitle = $conversation?->getBookTitle() ?? $book?->getTitle();
?>
<body class="messages-page">
    <?php require __DIR__ . '/../partials/header.php'; ?>

    <main class="messages-main">
        <div class="messages-heading">
            <p class="eyebrow">TomTroc</p>
            <h1>Messagerie</h1>
            <p>Échangez avec les lecteurs autour des livres.</p>
        </div>

        <section class="messages-layout" aria-label="Vos conversations">
            <aside class="conversation-list" aria-label="Liste des conversations">
                <h2>Messages</h2>
                <?php if ($conversations === []): ?>
                    <p class="conversation-empty">Aucune conversation pour le moment. Depuis la fiche d’un livre, vous pouvez contacter son propriétaire.</p>
                <?php else: ?>
                    <div class="conversation-items">
                        <?php foreach ($conversations as $item): ?>
                            <a class="conversation-item <?= $item->getId() === $selectedId ? 'is-selected' : '' ?>" href="index.php?page=messagerie&amp;conversation_id=<?= $item->getId() ?>">
                                <span class="conversation-avatar" aria-hidden="true"><?= htmlspecialchars(strtoupper(substr($item->getOtherPseudo(), 0, 1)), ENT_QUOTES, 'UTF-8') ?></span>
                                <span class="conversation-summary">
                                    <span class="conversation-person"><?= htmlspecialchars($item->getOtherPseudo(), ENT_QUOTES, 'UTF-8') ?></span>
                                    <span class="conversation-book-title"><?= htmlspecialchars($item->getBookTitle(), ENT_QUOTES, 'UTF-8') ?></span>
                                    <span class="conversation-last-message"><?= htmlspecialchars($item->getLastMessage(), ENT_QUOTES, 'UTF-8') ?></span>
                                </span>
                                <?php if ($item->getUnreadCount() > 0): ?>
                                    <span class="conversation-unread" aria-label="<?= $item->getUnreadCount() ?> messages non lus"><?= $item->getUnreadCount() ?></span>
                                <?php endif; ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </aside>

            <section class="conversation-panel" aria-label="Conversation en cours">
                <?php if ($errors !== []): ?>
                    <ul class="form-errors" role="alert">
                        <?php foreach ($errors as $error): ?>
                            <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>

                <?php if ($peerName !== null): ?>
                    <header class="conversation-header">
                        <span class="conversation-avatar" aria-hidden="true"><?= htmlspecialchars(strtoupper(substr($peerName, 0, 1)), ENT_QUOTES, 'UTF-8') ?></span>
                        <div>
                            <h2><?= htmlspecialchars($peerName, ENT_QUOTES, 'UTF-8') ?></h2>
                            <?php if ($bookTitle !== null): ?>
                                <p>À propos de « <?= htmlspecialchars($bookTitle, ENT_QUOTES, 'UTF-8') ?> »</p>
                            <?php endif; ?>
                        </div>
                    </header>

                    <div class="message-thread" aria-live="polite">
                        <?php if ($messages === []): ?>
                            <p class="thread-empty">Cette conversation commence ici. Présentez-vous et parlez du livre qui vous intéresse.</p>
                        <?php else: ?>
                            <?php foreach ($messages as $message): ?>
                                <?php $isMine = $message->getSenderId() === $user->getId(); ?>
                                <article class="message-bubble <?= $isMine ? 'message-mine' : 'message-theirs' ?>">
                                    <p><?= nl2br(htmlspecialchars($message->getBody(), ENT_QUOTES, 'UTF-8')) ?></p>
                                    <time datetime="<?= htmlspecialchars($message->getCreatedAt() ?? '', ENT_QUOTES, 'UTF-8') ?>">
                                        <?= $message->getCreatedAt() !== null ? htmlspecialchars((new DateTimeImmutable($message->getCreatedAt()))->format('d/m/Y à H:i'), ENT_QUOTES, 'UTF-8') : '' ?>
                                    </time>
                                </article>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>

                    <form class="message-compose" action="index.php?page=messagerie" method="post">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                        <?php if ($conversation !== null): ?>
                            <input type="hidden" name="conversation_id" value="<?= $conversation->getId() ?>">
                        <?php else: ?>
                            <input type="hidden" name="destinataire_id" value="<?= $recipient?->getId() ?? 0 ?>">
                            <input type="hidden" name="livre_id" value="<?= $book?->getId() ?? 0 ?>">
                        <?php endif; ?>
                        <label class="visually-hidden" for="message-body">Votre message</label>
                        <textarea id="message-body" name="message" rows="4" maxlength="4000" placeholder="Écrivez votre message…" required><?= htmlspecialchars($messageBody, ENT_QUOTES, 'UTF-8') ?></textarea>
                        <div class="message-compose-footer">
                            <span>4 000 caractères maximum</span>
                            <button class="button button-green" type="submit">Envoyer le message <span aria-hidden="true">→</span></button>
                        </div>
                    </form>
                <?php else: ?>
                    <div class="conversation-placeholder">
                        <span class="placeholder-icon" aria-hidden="true">✉</span>
                        <h2>Vos conversations vous attendent</h2>
                        <p>Sélectionnez une conversation ou contactez un lecteur depuis la fiche d’un livre.</p>
                        <a class="button button-light" href="index.php?page=livres">Découvrir les livres</a>
                    </div>
                <?php endif; ?>
            </section>
        </section>
    </main>

    <?php require __DIR__ . '/../partials/footer.php'; ?>
</body>
</html>
