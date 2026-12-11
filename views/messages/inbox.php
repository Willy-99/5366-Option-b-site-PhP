<!doctype html>
<html lang="fr">
<?php
$pageDescription = 'Retrouvez vos conversations avec les lecteurs TomTroc.';
require __DIR__ . '/../partials/head.php';
$selectedId = $conversation?->getId() ?? -1;
$peerName = $conversation?->getOtherPseudo() ?? $recipient?->getPseudo();
$avatarFor = static function (?string $avatarPath, string $pseudo): string {
    if ($avatarPath !== null && $avatarPath !== '') {
        return $avatarPath;
    }

    if (strcasecmp($pseudo, 'Admin') === 0) {
        return 'public/images/avatar_Admin.jpeg';
    }

    $accountAvatars = [
        'camilleclublit' => 'public/images/avatar_04.jpg',
        'hugo1990_12' => 'public/images/avatar_05.jpg',
        'juju1432' => 'public/images/avatar_06.jpeg',
    ];
    $accountKey = strtolower($pseudo);

    if (isset($accountAvatars[$accountKey])) {
        return $accountAvatars[$accountKey];
    }

    $fallbackAvatars = [
        'public/images/avatar_04.jpg',
        'public/images/avatar_05.jpg',
        'public/images/avatar_06.jpeg',
    ];

    return $fallbackAvatars[abs(crc32(strtolower($pseudo))) % count($fallbackAvatars)];
};
$mobileConversationOpen = $peerName !== null;
$sampleMessages = [
    ['senderPseudo' => $user->getPseudo(), 'avatarPath' => $avatarFor($user->getAvatarPath(), $user->getPseudo()), 'body' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. J’ai découvert votre annonce et le livre m’intéresse beaucoup. Est-il toujours disponible ?', 'createdAt' => (new DateTimeImmutable('-20 minutes'))->format('Y-m-d H:i:s'), 'isMine' => true],
    ['senderPseudo' => $peerName ?? 'Lecteur', 'avatarPath' => $avatarFor(null, $peerName ?? 'Lecteur'), 'body' => 'Bonjour ! Oui, il est toujours disponible. Je serais ravi d’échanger avec vous à son sujet.', 'createdAt' => (new DateTimeImmutable('-16 minutes'))->format('Y-m-d H:i:s'), 'isMine' => false],
    ['senderPseudo' => $user->getPseudo(), 'avatarPath' => $avatarFor($user->getAvatarPath(), $user->getPseudo()), 'body' => 'Merci pour votre réponse. J’aime beaucoup cet auteur et je peux vous proposer un livre de ma bibliothèque en échange.', 'createdAt' => (new DateTimeImmutable('-11 minutes'))->format('Y-m-d H:i:s'), 'isMine' => true],
    ['senderPseudo' => $peerName ?? 'Lecteur', 'avatarPath' => $avatarFor(null, $peerName ?? 'Lecteur'), 'body' => 'Avec plaisir. Envoyez-moi le titre et nous pourrons discuter des modalités de l’échange.', 'createdAt' => (new DateTimeImmutable('-5 minutes'))->format('Y-m-d H:i:s'), 'isMine' => false],
];
?>
<body class="messages-page">
    <?php require __DIR__ . '/../partials/header.php'; ?>

    <main class="messages-main">
        <section class="messages-layout <?= $mobileConversationOpen ? 'has-active-conversation' : '' ?>" aria-label="Vos conversations">
            <aside class="conversation-list" aria-label="Liste des conversations">
                <h2>Messagerie</h2>
                <?php if ($conversations === []): ?>
                    <p class="conversation-empty">Aucune conversation pour le moment. Depuis la fiche d’un livre, vous pouvez contacter son propriétaire.</p>
                <?php else: ?>
                    <div class="conversation-items">
                        <?php foreach ($conversations as $item): ?>
                            <a class="conversation-item <?= $item->getId() === $selectedId ? 'is-selected' : '' ?>" href="index.php?page=messagerie&amp;conversation_id=<?= $item->getId() ?>">
                                <span class="conversation-avatar" aria-hidden="true"><img src="<?= htmlspecialchars($avatarFor($item->getOtherAvatarPath(), $item->getOtherPseudo()), ENT_QUOTES, 'UTF-8') ?>" alt=""></span>
                                <span class="conversation-summary">
                                    <span class="conversation-contact-line">
                                        <span class="conversation-person"><?= htmlspecialchars($item->getOtherPseudo(), ENT_QUOTES, 'UTF-8') ?></span>
                                        <?php if ($item->getLastMessageAt() !== null): ?>
                                            <time class="conversation-time" datetime="<?= htmlspecialchars($item->getLastMessageAt(), ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars((new DateTimeImmutable($item->getLastMessageAt()))->format('H:i'), ENT_QUOTES, 'UTF-8') ?></time>
                                        <?php endif; ?>
                                    </span>
                                    <span class="conversation-last-message"><?= htmlspecialchars($item->getLastMessage(), ENT_QUOTES, 'UTF-8') ?></span>
                                </span>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </aside>

            <section class="conversation-panel" aria-label="Conversation en cours">
                <?php if ($mobileConversationOpen): ?>
                    <a class="mobile-conversation-back" href="index.php?page=messagerie">← Retour</a>
                <?php endif; ?>
                <?php if ($errors !== []): ?>
                    <ul class="form-errors" role="alert">
                        <?php foreach ($errors as $error): ?>
                            <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>

                <?php if ($peerName !== null): ?>
                    <header class="conversation-header">
                        <span class="conversation-avatar" aria-hidden="true"><img src="<?= htmlspecialchars($avatarFor($conversation?->getOtherAvatarPath() ?? $recipient?->getAvatarPath(), $peerName), ENT_QUOTES, 'UTF-8') ?>" alt=""></span>
                        <div>
                            <h2><?= htmlspecialchars($peerName, ENT_QUOTES, 'UTF-8') ?></h2>
                        </div>
                    </header>

                    <div class="message-thread" aria-live="polite">
                        <?php if ($messages === []): ?>
                            <?php if ($conversation !== null): ?>
                                <?php foreach ($sampleMessages as $sample): ?>
                                    <?php $sampleDate = new DateTimeImmutable($sample['createdAt']); ?>
                                    <article class="message-bubble <?= $sample['isMine'] ? 'message-mine' : 'message-theirs' ?>">
                                        <div class="message-meta">
                                            <span class="message-sender-avatar" aria-label="Avatar de <?= htmlspecialchars($sample['senderPseudo'], ENT_QUOTES, 'UTF-8') ?>">
                                                <?php if ($sample['avatarPath'] !== null): ?>
                                                    <img src="<?= htmlspecialchars($sample['avatarPath'], ENT_QUOTES, 'UTF-8') ?>" alt="">
                                                <?php else: ?>
                                                    <?= htmlspecialchars(strtoupper(substr($sample['senderPseudo'], 0, 1)), ENT_QUOTES, 'UTF-8') ?>
                                                <?php endif; ?>
                                            </span>
                                            <time datetime="<?= htmlspecialchars($sampleDate->format('Y-m-d H:i:s'), ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($sampleDate->format('d.m H:i'), ENT_QUOTES, 'UTF-8') ?></time>
                                        </div>
                                        <div class="message-body"><p><?= htmlspecialchars($sample['body'], ENT_QUOTES, 'UTF-8') ?></p></div>
                                    </article>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <p class="thread-empty">Cette conversation commence ici. Présentez-vous et parlez du livre qui vous intéresse.</p>
                            <?php endif; ?>
                        <?php else: ?>
                            <?php foreach ($messages as $message): ?>
                                <?php $isMine = $message->getSenderId() === $user->getId(); ?>
                                <?php $messageDate = $message->getCreatedAt() !== null ? new DateTimeImmutable($message->getCreatedAt()) : null; ?>
                                <article class="message-bubble <?= $isMine ? 'message-mine' : 'message-theirs' ?>">
                                    <div class="message-meta">
                                        <span class="message-sender-avatar" aria-label="Avatar de <?= htmlspecialchars($message->getSenderPseudo(), ENT_QUOTES, 'UTF-8') ?>">
                                            <img src="<?= htmlspecialchars($avatarFor($message->getSenderAvatarPath(), $message->getSenderPseudo()), ENT_QUOTES, 'UTF-8') ?>" alt="">
                                        </span>
                                        <?php if ($messageDate !== null): ?>
                                            <time datetime="<?= htmlspecialchars($messageDate->format('Y-m-d H:i:s'), ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($messageDate->format('d.m H:i'), ENT_QUOTES, 'UTF-8') ?></time>
                                        <?php endif; ?>
                                    </div>
                                    <div class="message-body"><p><?= nl2br(htmlspecialchars($message->getBody(), ENT_QUOTES, 'UTF-8')) ?></p></div>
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
                        <textarea id="message-body" name="message" rows="1" maxlength="4000" placeholder="Taper Votre message ici." required><?= htmlspecialchars($messageBody, ENT_QUOTES, 'UTF-8') ?></textarea>
                        <button class="button button-green" type="submit">Envoyer</button>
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
