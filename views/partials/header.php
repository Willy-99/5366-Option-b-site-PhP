<header class="site-header">
    <a class="brand" href="index.php" aria-label="TomTroc, accueil">
        <span class="brand-mark" aria-hidden="true"><span>T</span><span>T</span></span>
        <span>Tom Troc</span>
    </a>

    <button class="mobile-menu-toggle" type="button" aria-label="Ouvrir le menu" aria-controls="header-menu" aria-expanded="false">
        <span aria-hidden="true"></span>
        <span aria-hidden="true"></span>
        <span aria-hidden="true"></span>
    </button>

    <div class="header-menu" id="header-menu">
        <nav class="main-nav" aria-label="Navigation principale">
            <a class="<?= $currentPage === 'accueil' ? 'is-current' : '' ?>" href="index.php" <?= $currentPage === 'accueil' ? 'aria-current="page"' : '' ?>>Accueil</a>
            <a class="<?= $currentPage === 'livres' ? 'is-current' : '' ?>" href="index.php?page=livres" <?= $currentPage === 'livres' ? 'aria-current="page"' : '' ?>>Nos livres à l’échange</a>
        </nav>

        <div class="header-actions">
            <button class="contrast-toggle" type="button" aria-label="Contraste renforcé" aria-pressed="false" title="Contraste renforcé" hidden>
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true" focusable="false">
                    <circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.8"/>
                    <path d="M12 3a9 9 0 0 1 0 18Z" fill="currentColor"/>
                </svg>
            </button>
            <span class="header-divider" aria-hidden="true" hidden></span>
        <a class="header-login <?= $currentPage === 'messagerie' ? 'is-current' : '' ?>" href="index.php?page=messagerie" <?= $currentPage === 'messagerie' ? 'aria-current="page"' : '' ?>>
    <svg class="header-icon message-icon"
        width="15"
        height="14"
        viewBox="0 0 15 14"
        fill="none"
        xmlns="http://www.w3.org/2000/svg"
        aria-hidden="true">
        <mask id="stroke0_41656_382" fill="white">
            <path d="M12.7648 11.1293C14.1447 9.95044 15 8.31177 15 6.5C15 2.91016 11.6421 0 7.5 0C3.35791 0 0 2.91016 0 6.5C0 10.0898 3.35791 13 7.5 13C8.74377 13 9.91675 12.7375 10.9493 12.2732C10.9642 12.2863 10.9808 12.2983 10.999 12.3088L12.349 13.0883C12.5491 13.2037 12.7991 13.0593 12.7991 12.8284V11.2695C12.7991 11.2178 12.7865 11.1704 12.7648 11.1293Z"/>
        </mask>
        <path d="M15 6.5C15 8.31177 14.1447 9.95044 12.7648 11.1293C12.7865 11.1704 12.7991 11.2178 12.7991 11.2695V12.8284C12.7991 13.0593 12.5491 13.2037 12.349 13.0883L10.999 12.3088C10.9808 12.2983 10.9642 12.2863 10.9493 12.2732C9.91675 12.7375 8.74377 13 7.5 13C3.35791 13 0 10.0898 0 6.5C0 2.91016 3.35791 0 7.5 0C11.6421 0 15 2.91016 15 6.5Z" stroke-width="1.42" stroke="#292929" mask="url(#stroke0_41656_382)"/>
    </svg>
    Messagerie
    <?php if (($messageUnreadCount ?? 0) > 0) : ?>
        <span class="message-count" role="status" aria-label="<?= (int) $messageUnreadCount ?> messages non lus"><?= (int) $messageUnreadCount ?></span>
    <?php endif; ?>
</a>
    <a class="header-login header-account <?= $currentPage === 'compte' ? 'is-current' : '' ?>" href="index.php?page=compte" <?= $currentPage === 'compte' ? 'aria-current="page"' : '' ?>>
        <svg class="header-icon account-icon"
            width="10"
            height="13"
            viewBox="0 0 10 13"
            fill="none"
            xmlns="http://www.w3.org/2000/svg"
            aria-hidden="true">
                <mask id="stroke0_43429_914" fill="white">
                    <path d="M4.64258 9.28613C7.20652 9.28613 9.28576 10.117 9.28613 11.1426C9.28613 12.1683 7.20676 13 4.64258 13C2.07853 12.9999 0 12.1682 0 11.1426C0.000376996 10.1171 2.07876 9.28619 4.64258 9.28613ZM4.64258 0C7.20666 0 9.28598 2.07853 9.28613 4.64258C9.28613 7.20676 7.20676 9.28613 4.64258 9.28613C2.07853 9.28598 0 7.20666 0 4.64258C0.000150744 2.07862 2.07862 0.000150744 4.64258 0Z"/>
                </mask>
                <path d="M4.64258 9.28613C7.20652 9.28613 9.28576 10.117 9.28613 11.1426C9.28613 12.1682 7.20676 13 4.64258 13C2.07853 12.9999 0 12.1682 0 11.1426C0.000376996 10.1171 2.07876 9.28619 4.64258 9.28613ZM4.64258 9.28613C7.20676 9.28613 9.28613 7.20676 9.28613 4.64258C9.28598 2.07853 7.20666 0 4.64258 0C2.07862 0.000150744 0.000150744 2.07862 0 4.64258C0 7.20666 2.07853 9.28598 4.64258 9.28613Z" stroke-width="1.42" stroke="#292929" mask="url(#stroke0_43429_914)"/>
        </svg>
        Mon compte
    </a>
        <?php if (!empty($_SESSION['user_id'])) : ?>
            <form class="header-logout-form header-connection" action="index.php?page=deconnexion" method="post">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars((new CsrfService())->getToken(), ENT_QUOTES, 'UTF-8') ?>">
                <button class="header-login header-logout" type="submit">Déconnexion</button>
            </form>
        <?php else : ?>
            <a class="header-login header-connection <?= $currentPage === 'connexion' ? 'is-current' : '' ?>" href="index.php?page=connexion" <?= $currentPage === 'connexion' ? 'aria-current="page"' : '' ?>>Connexion</a>
        <?php endif; ?>
        </div>
    </div>
</header>

<script>
    (() => {
        const header = document.querySelector('.site-header');
        const menuToggle = header?.querySelector('.mobile-menu-toggle');

        if (!header || !menuToggle) return;

        menuToggle.addEventListener('click', () => {
            const isOpen = menuToggle.getAttribute('aria-expanded') === 'true';
            menuToggle.setAttribute('aria-expanded', String(!isOpen));
            menuToggle.setAttribute('aria-label', isOpen ? 'Ouvrir le menu' : 'Fermer le menu');
            header.classList.toggle('is-menu-open', !isOpen);
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                menuToggle.setAttribute('aria-expanded', 'false');
                menuToggle.setAttribute('aria-label', 'Ouvrir le menu');
                header.classList.remove('is-menu-open');
            }
        });
    })();
</script>

<script>
    (() => {
        const button = document.querySelector('.contrast-toggle');
        const divider = document.querySelector('.header-divider');
        if (!button) return;

        const root = document.documentElement;
        const applyContrast = (enabled) => {
            if (enabled) {
                root.dataset.contrast = 'high';
            } else {
                delete root.dataset.contrast;
            }
            button.setAttribute('aria-pressed', String(enabled));
        };

        applyContrast(root.dataset.contrast === 'high');
        button.hidden = false;
        if (divider) divider.hidden = false;

        button.addEventListener('click', () => {
            const enabled = root.dataset.contrast !== 'high';
            applyContrast(enabled);
            try {
                localStorage.setItem('tomtroc-contrast', enabled ? 'high' : 'normal');
            } catch (error) {
                // Le choix reste actif sur cette page.
            }
        });

        window.addEventListener('storage', (event) => {
            if (event.key === 'tomtroc-contrast' || event.key === null) {
                applyContrast(event.newValue === 'high');
            }
        });
    })();
</script>