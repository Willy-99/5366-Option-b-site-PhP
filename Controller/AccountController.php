<?php

final class AccountController
{
    private UserService $userService;
    private LibraryService $libraryService;
    private CsrfService $csrfService;

    public function __construct()
    {
        $this->userService = new UserService();
        $this->libraryService = new LibraryService();
        $this->csrfService = new CsrfService();
    }

    public function showAccount(): void
    {
        $user = $this->getAuthenticatedUser();

        if ($user === null) {
            $this->redirect('index.php?page=connexion');
        }

        $profileErrors = [];
        $profileValues = ['pseudo' => $user->getPseudo(), 'email' => $user->getEmail()];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $profileValues = [
                'pseudo' => isset($_POST['pseudo']) && is_string($_POST['pseudo']) ? trim($_POST['pseudo']) : '',
                'email' => isset($_POST['email']) && is_string($_POST['email']) ? trim($_POST['email']) : '',
            ];

            if (!$this->csrfService->isValid($_POST['csrf_token'] ?? null)) {
                $profileErrors[] = 'Le formulaire a expiré. Recharge la page et réessaie.';
            } else {
                $result = $this->userService->updateProfile($user->getId(), $_POST);
                $profileErrors = $result['errors'];

                if ($result['user'] instanceof User) {
                    $_SESSION['flash_message'] = 'Les informations de ton compte ont été mises à jour.';
                    $this->redirect('index.php?page=compte');
                }
            }
        }

        $this->renderAccount($user, $profileErrors, $profileValues);
    }

    public function addBook(): void
    {
        $user = $this->getAuthenticatedUser();

        if ($user === null) {
            $this->redirect('index.php?page=connexion');
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('index.php?page=compte');
        }

        $bookValues = $this->getBookFormValues($_POST);

        if (!$this->csrfService->isValid($_POST['csrf_token'] ?? null)) {
            $bookErrors = ['Le formulaire a expiré. Recharge la page et réessaie.'];
        } else {
            $result = $this->libraryService->createBook($user->getId(), $_POST, $_FILES['image'] ?? []);
            $bookErrors = $result['errors'];

            if ($result['book'] instanceof Livre) {
                $_SESSION['flash_message'] = 'Le livre a été ajouté à ta bibliothèque.';
                $this->redirect('index.php?page=compte');
            }
        }

        $this->renderAccount(
            $user,
            [],
            ['pseudo' => $user->getPseudo(), 'email' => $user->getEmail()],
            $bookErrors,
            $bookValues
        );
    }

    public function deleteBook(): void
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

        $bookId = $this->positiveInt($_POST['book_id'] ?? null);
        $deleted = $bookId !== null && $this->libraryService->deleteBook($user->getId(), $bookId);
        $_SESSION['flash_message'] = $deleted
            ? 'Le livre a été supprimé de ta bibliothèque.'
            : 'Ce livre ne se trouve pas dans ta bibliothèque.';

        $this->redirect('index.php?page=compte');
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

    private function renderAccount(
        User $user,
        array $profileErrors = [],
        ?array $profileValues = null,
        array $bookErrors = [],
        ?array $bookValues = null
    ): void {
        $flashMessage = isset($_SESSION['flash_message']) && is_string($_SESSION['flash_message'])
            ? $_SESSION['flash_message']
            : null;
        unset($_SESSION['flash_message']);

        $view = new View('Mon compte - TomTroc', 'compte');
        $view->render('account/profile', [
            'user' => $user,
            'profileErrors' => $profileErrors,
            'profileValues' => $profileValues ?? ['pseudo' => $user->getPseudo(), 'email' => $user->getEmail()],
            'bookErrors' => $bookErrors,
            'bookValues' => $bookValues ?? ['title' => '', 'author' => '', 'description' => '', 'status' => 'available'],
            'books' => $this->libraryService->getBooksForUser($user->getId()),
            'bookStatusOptions' => $this->libraryService->getStatusOptions(),
            'csrfToken' => $this->csrfService->getToken(),
            'flashMessage' => $flashMessage,
        ]);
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

    private function getBookFormValues(array $data): array
    {
        return [
            'title' => isset($data['title']) && is_string($data['title']) ? $data['title'] : '',
            'author' => isset($data['author']) && is_string($data['author']) ? $data['author'] : '',
            'description' => isset($data['description']) && is_string($data['description']) ? $data['description'] : '',
            'status' => isset($data['status']) && is_string($data['status']) ? $data['status'] : 'available',
        ];
    }

    private function positiveInt(mixed $value): ?int
    {
        $id = filter_var($value, FILTER_VALIDATE_INT);

        return $id !== false && $id !== null && $id > 0 ? $id : null;
    }

    private function redirect(string $url): void
    {
        header('Location: ' . $url);
        exit;
    }
}
