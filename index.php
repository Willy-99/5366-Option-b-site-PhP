<?php

declare(strict_types=1);

require_once __DIR__ . '/config/autoload.php';

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'httponly' => true,
        'secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'samesite' => 'Lax',
    ]);
    session_start();
}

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
        case 'modifier-livre':
            $livreController = new LivreController();
            $livreController->editBook();
            break;
        case 'notre-projet':
            $presentationController = new PresentationController();
            $presentationController->index();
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
