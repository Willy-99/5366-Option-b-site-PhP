<?php

declare(strict_types=1);

final class AuthController
{
    private UserService $userService;
    private CsrfService $csrfService;

    public function __construct()
    {
        $this->userService = new UserService();
        $this->csrfService = new CsrfService();
    }

    public function login(): void
    {
        if (isset($_SESSION['user_id'])) {
            $this->redirect('index.php?page=compte');
        }

        $errors = [];
        $formValues = ['email' => ''];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $formValues['email'] = isset($_POST['email']) && is_string($_POST['email'])
                ? trim($_POST['email'])
                : '';

            if (!$this->csrfService->isValid($_POST['csrf_token'] ?? null)) {
                $errors[] = 'Le formulaire a expiré. Recharge la page et réessaie.';
            } else {
                $password = isset($_POST['password']) && is_string($_POST['password'])
                    ? $_POST['password']
                    : '';
                $user = $this->userService->authenticate($formValues['email'], $password);

                if ($user === null) {
                    $errors[] = 'Adresse e-mail ou mot de passe incorrect.';
                } else {
                    session_regenerate_id(true);
                    $_SESSION['user_id'] = $user->getId();
                    $this->redirectAfterAuthentication();
                }
            }
        }

        $view = new View('Connexion - TomTroc', 'connexion');
        $view->render('auth/login', [
            'errors' => $errors,
            'formValues' => $formValues,
            'csrfToken' => $this->csrfService->getToken(),
        ]);
    }

    public function register(): void
    {
        if (isset($_SESSION['user_id'])) {
            $this->redirect('index.php?page=compte');
        }

        $errors = [];
        $formValues = ['pseudo' => '', 'email' => ''];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $formValues = [
                'pseudo' => isset($_POST['pseudo']) && is_string($_POST['pseudo']) ? trim($_POST['pseudo']) : '',
                'email' => isset($_POST['email']) && is_string($_POST['email']) ? trim($_POST['email']) : '',
            ];

            if (!$this->csrfService->isValid($_POST['csrf_token'] ?? null)) {
                $errors[] = 'Le formulaire a expiré. Recharge la page et réessaie.';
            } else {
                $result = $this->userService->register($_POST);
                $errors = $result['errors'];

                if ($result['user'] instanceof User) {
                    session_regenerate_id(true);
                    $_SESSION['user_id'] = $result['user']->getId();
                    $_SESSION['flash_message'] = 'Ton compte a bien été créé.';
                    $this->redirectAfterAuthentication();
                }
            }
        }

        $view = new View('Inscription - TomTroc', 'inscription');
        $view->render('auth/register', [
            'errors' => $errors,
            'formValues' => $formValues,
            'csrfToken' => $this->csrfService->getToken(),
        ]);
    }

    public function logout(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST'
            || !$this->csrfService->isValid($_POST['csrf_token'] ?? null)
        ) {
            http_response_code(403);
            (new View('Action refusée - TomTroc'))->render('errors/forbidden');
            return;
        }

        $_SESSION = [];
        session_regenerate_id(true);
        $this->redirect('index.php');
    }

    private function redirect(string $url): void
    {
        header('Location: ' . $url);
        exit;
    }

    private function redirectAfterAuthentication(): void
    {
        $context = $_SESSION['pending_message_context'] ?? null;
        unset($_SESSION['pending_message_context']);

        if (is_array($context)
            && isset($context['destinataire_id'], $context['livre_id'])
            && is_int($context['destinataire_id'])
            && is_int($context['livre_id'])
        ) {
            $this->redirect(
                'index.php?page=messagerie&destinataire_id=' . $context['destinataire_id']
                . '&livre_id=' . $context['livre_id']
            );
        }

        $this->redirect('index.php?page=compte');
    }
}
