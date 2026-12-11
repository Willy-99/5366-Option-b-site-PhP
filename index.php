<?php

require_once __DIR__ . '/config/autoload.php';
require_once __DIR__ . '/config/config.php';

$page = $_GET['page'] ?? 'accueil';
try {
    $messageUnreadCount = 0;
    $currentUserId = filter_var($_SESSION['user_id'] ?? null, FILTER_VALIDATE_INT);

    if ($currentUserId !== false && $currentUserId !== null && $currentUserId > 0) {
        $messageUnreadCount = (new MessageManager())->getUnreadCount((int) $currentUserId);
    }

    $GLOBALS['messageUnreadCount'] = $messageUnreadCount;

    switch ($page) {
        case 'connexion':
            $authController = new AuthController();
            $authController->login();
            break;
        case 'inscription':
            $authController = new AuthController();
            $authController->register();
            break;
        case 'compte':
            $accountController = new AccountController();
            $accountController->showAccount();
            break;
        case 'ajouter-livre':
            $accountController = new AccountController();
            $accountController->addBook();
            break;
        case 'supprimer-livre':
            $accountController = new AccountController();
            $accountController->deleteBook();
            break;
        case 'changer-disponibilite':
            $accountController = new AccountController();
            $accountController->changeAvailability();
            break;
        case 'modifier-avatar':
            $accountController = new AccountController();
            $accountController->updateAvatar();
            break;
        case 'supprimer-compte':
            $accountController = new AccountController();
            $accountController->deleteAccount();
            break;
        case 'messagerie':
            $messageController = new MessageController();
            $messageController->showInbox();
            break;
        case 'deconnexion':
            $authController = new AuthController();
            $authController->logout();
            break;
        case 'livres':
            $livreController = new LivreController();
            $livreController->showAllBook();
            break;
        case 'livre':
            $livreController = new LivreController();
            $livreController->showDetailBook();
            break;
        case 'profil':
            $profileController = new ProfileController();
            $profileController->showProfile();
            break;
        case 'modifier-livre':
            $livreController = new LivreController();
            $livreController->editBook();
            break;
        case 'notre-projet':
            $presentationController = new PresentationController();
            $presentationController->index();
            break;
        case 'mentions-legales':
            http_response_code(404);
            (new View('Mentions légales indisponibles - TomTroc'))->render('errors/unavailable');
            break;
        default:
            $livreController = new LivreController();
            $livreController->showLastBook();
    }
} catch (PDOException | RuntimeException $exception) {
    $previousException = $exception->getPrevious();
    $logMessage = $exception->getMessage();

    if ($previousException instanceof Throwable) {
        $logMessage .= ' Cause : ' . $previousException->getMessage();
    }

    // Envoie l'erreur au journal du serveur PHP (visible dans le terminal
    // avec `php -S`), même si php.ini définit un fichier error_log séparé.
    error_log($logMessage, 4);
    http_response_code(503);
    (new View('Base de données indisponible - TomTroc'))->render('errors/database');
}
