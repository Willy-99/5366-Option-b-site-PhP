<?php

final class LivreController
{
    /** Affiche les quatre derniers livres sur la page d'accueil. */
    public function showLastBook(): void
    {
        $livreManager = new LivreManager();
        $livres = $livreManager->getLastLivres();

        $view = new View('TomTroc - Les livres se partagent', 'accueil');
        $view->render('home', ['livres' => $livres]);
    }

    /** Affiche tous les livres disponibles, avec une recherche facultative. */
    public function showAllBook(): void
    {
        $livreManager = new LivreManager();
        $searchTerm = isset($_GET['q']) && is_string($_GET['q'])
            ? trim($_GET['q'])
            : '';
        $livres = $livreManager->getAllLivres($searchTerm);

        $view = new View('Nos livres - TomTroc', 'livres');
        $view->render('books/index', [
            'livres' => $livres,
            'searchTerm' => $searchTerm,
        ]);
    }

    /** Affiche le détail du livre demandé par son identifiant. */
    public function showDetailBook(): void
    {
        $livre = Livre::GetById($_GET['id'] ?? null);

        if ($livre === null) {
            $this->showBookNotFound();
            return;
        }

        $view = new View($livre->getTitle() . ' - TomTroc', 'livres');
        $view->render('books/detail', ['livre' => $livre]);
    }

    /** Affiche le formulaire de modification d'un livre existant. */
    public function editBook(): void
    {
        $userId = filter_var($_SESSION['user_id'] ?? null, FILTER_VALIDATE_INT);

        if ($userId === false || $userId === null || $userId < 1) {
            $this->redirect('index.php?page=connexion');
        }

        $livre = Livre::GetById($_GET['id'] ?? null);

        if ($livre === null || $livre->getOwnerId() !== (int) $userId) {
            $this->showBookNotFound();
            return;
        }

        $libraryService = new LibraryService();
        $csrfService = new CsrfService();
        $errors = [];
        $formValues = [
            'title' => $livre->getTitle(),
            'author' => $livre->getAuthor(),
            'description' => $livre->getDescription() ?? '',
            'status' => $livre->getStatus(),
        ];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $formValues = [
                'title' => isset($_POST['title']) && is_string($_POST['title']) ? $_POST['title'] : '',
                'author' => isset($_POST['author']) && is_string($_POST['author']) ? $_POST['author'] : '',
                'description' => isset($_POST['description']) && is_string($_POST['description']) ? $_POST['description'] : '',
                'status' => isset($_POST['status']) && is_string($_POST['status']) ? $_POST['status'] : 'available',
            ];

            if (!$csrfService->isValid($_POST['csrf_token'] ?? null)) {
                $errors[] = 'Le formulaire a expiré. Recharge la page et réessaie.';
            } else {
                $result = $libraryService->updateBook((int) $userId, $livre->getId(), $_POST, $_FILES['image'] ?? []);
                $errors = $result['errors'];

                if ($errors === []) {
                    $_SESSION['flash_message'] = 'Les informations du livre ont été mises à jour.';
                    $this->redirect('index.php?page=compte');
                }
            }
        }

        (new View('Modifier les informations - TomTroc', 'compte'))->render('books/edit', [
            'livre' => $livre,
            'errors' => $errors,
            'formValues' => $formValues,
            'bookStatusOptions' => $libraryService->getStatusOptions(),
            'csrfToken' => $csrfService->getToken(),
        ]);
    }

    private function showBookNotFound(): void
    {
        http_response_code(404);
        (new View('Livre introuvable - TomTroc', 'livres'))->render('errors/not-found');
    }

    private function redirect(string $url): void
    {
        header('Location: ' . $url);
        exit;
    }
}
