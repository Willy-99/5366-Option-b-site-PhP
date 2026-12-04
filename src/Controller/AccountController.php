<?php

declare(strict_types=1);

final class AccountController
{
    private UserService $userService;
    private CsrfService $csrfService;

    public function __construct()
    {
        $this->userService = new UserService();
        $this->csrfService = new CsrfService();
    }

    public function showAccount(): void
    {
        $user = $this->getAuthenticatedUser();

        if ($user === null) {
            $this->redirect('index.php?page=connexion');
        }

        $errors = [];
        $formValues = ['pseudo' => $user->getPseudo(), 'email' => $user->getEmail()];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $formValues = [
                'pseudo' => isset($_POST['pseudo']) && is_string($_POST['pseudo']) ? trim($_POST['pseudo']) : '',
                'email' => isset($_POST['email']) && is_string($_POST['email']) ? trim($_POST['email']) : '',
            ];

            if (!$this->csrfService->isValid($_POST['csrf_token'] ?? null)) {
                $errors[] = 'Le formulaire a expiré. Recharge la page et réessaie.';
            } else {
                $result = $this->userService->updateProfile($user->getId(), $_POST);
                $errors = $result['errors'];

                if ($result['user'] instanceof User) {
                    $_SESSION['flash_message'] = 'Les informations de ton compte ont été mises à jour.';
                    $this->redirect('index.php?page=compte');
                }
            }
        }

        $flashMessage = isset($_SESSION['flash_message']) && is_string($_SESSION['flash_message'])
            ? $_SESSION['flash_message']
            : null;
        unset($_SESSION['flash_message']);

        $view = new View('Mon compte - TomTroc', 'compte');
        $view->render('account/profile', [
            'user' => $user,
            'errors' => $errors,
            'formValues' => $formValues,
            'csrfToken' => $this->csrfService->getToken(),
            'flashMessage' => $flashMessage,
        ]);
    }

    public function deleteAccount(): void
    {
        $user = $this->getAuthenticatedUser();

        if ($user === null) {
            $this->redirect('index.php?page=connexion');
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST'
            || !$this->csrfService->isValid($_POST['csrf_token'] ?? null)
        ) {
            http_response_code(403);
            (new View('Action refusée - TomTroc'))->render('errors/forbidden');
            return;
        }

        $this->userService->deleteUser($user->getId());
        $_SESSION = [];
        session_regenerate_id(true);
        $this->redirect('index.php');
    }

    private function getAuthenticatedUser(): ?User
    {
        $id = filter_var($_SESSION['user_id'] ?? null, FILTER_VALIDATE_INT);

        if ($id === false || $id === null || $id < 1) {
            return null;
        }

        $user = $this->userService->getUserById($id);

        if ($user === null) {
            unset($_SESSION['user_id']);
        }

        return $user;
    }

    private function redirect(string $url): void
    {
        header('Location: ' . $url);
        exit;
    }
}
