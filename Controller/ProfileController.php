<?php

final class ProfileController
{
    private UserService $userService;
    private LibraryService $libraryService;

    public function __construct()
    {
        $this->userService = new UserService();
        $this->libraryService = new LibraryService();
    }

    public function showProfile(): void
    {
        $userId = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);

        if ($userId === false || $userId === null || $userId < 1) {
            $this->showNotFound();
            return;
        }

        $user = $this->userService->getPublicProfileById($userId);

        if ($user === null) {
            $this->showNotFound();
            return;
        }

        $currentUserId = filter_var($_SESSION['user_id'] ?? null, FILTER_VALIDATE_INT);
        $view = new View($user->getPseudo() . ' - TomTroc', 'profil');
        $view->render('users/profile', [
            'user' => $user,
            'books' => $this->libraryService->getPublicBooksForUser($user->getId()),
            'bookStatusOptions' => $this->libraryService->getStatusOptions(),
            'isOwnProfile' => $currentUserId !== false && (int) $currentUserId === $user->getId(),
        ]);
    }

    private function showNotFound(): void
    {
        http_response_code(404);
        (new View('Profil introuvable - TomTroc'))->render('errors/profile-not-found');
    }
}
