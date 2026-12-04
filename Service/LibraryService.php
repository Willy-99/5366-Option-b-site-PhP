<?php

final class LibraryService
{
    private const STATUSES = [
        'available' => 'Disponible',
        'reserved' => 'Réservé',
        'unavailable' => 'Indisponible',
    ];

    private LivreManager $bookManager;
    private BookImageService $imageService;

    public function __construct()
    {
        $this->bookManager = new LivreManager();
        $this->imageService = new BookImageService();
    }

    /** @return array<string, string> */
    public function getStatusOptions(): array
    {
        return self::STATUSES;
    }

    /** @return Livre[] */
    public function getBooksForUser(int $userId): array
    {
        return $this->bookManager->getBooksByOwnerId($userId);
    }

    /** @return Livre[] */
    public function getPublicBooksForUser(int $userId): array
    {
        return $this->bookManager->getBooksByOwnerId($userId);
    }

    /** @return array{book: Livre|null, errors: string[]} */
    public function createBook(int $ownerId, array $data, array $imageFile = []): array
    {
        [$values, $errors] = $this->validateBookData($data);

        if ($errors !== []) {
            return ['book' => null, 'errors' => $errors];
        }

        $image = $this->imageService->store($imageFile);

        if ($image['error'] !== null) {
            return ['book' => null, 'errors' => [$image['error']]];
        }

        $book = new Livre();
        $book->setOwnerId($ownerId);
        $book->setTitle($values['title']);
        $book->setAuthor($values['author']);
        $book->setGenre('Autre');
        $book->setDescription($values['description'] !== '' ? $values['description'] : null);
        $book->setImagePath($image['path']);
        $book->setStatus($values['status']);

        return ['book' => $this->bookManager->create($book), 'errors' => []];
    }

    /** @return array{book: Livre|null, errors: string[]} */
    public function updateBook(int $ownerId, int $bookId, array $data, array $imageFile = []): array
    {
        $book = Livre::GetById($bookId);

        if ($book === null || $book->getOwnerId() !== $ownerId) {
            return ['book' => null, 'errors' => ['Ce livre n’existe pas dans ta bibliothèque.']];
        }

        [$values, $errors] = $this->validateBookData($data);

        if ($errors !== []) {
            return ['book' => $book, 'errors' => $errors];
        }

        $image = $this->imageService->store($imageFile);

        if ($image['error'] !== null) {
            return ['book' => $book, 'errors' => [$image['error']]];
        }

        $oldImagePath = $book->getImagePath();
        $book->setTitle($values['title']);
        $book->setAuthor($values['author']);
        $book->setDescription($values['description'] !== '' ? $values['description'] : null);
        $book->setStatus($values['status']);

        if ($image['path'] !== null) {
            $book->setImagePath($image['path']);
        }

        $this->bookManager->updateForOwner($book, $ownerId);

        if ($image['path'] !== null) {
            $this->imageService->deleteUploadedImage($oldImagePath);
        }

        return ['book' => $book, 'errors' => []];
    }

    public function deleteBook(int $ownerId, int $bookId): bool
    {
        $book = Livre::GetById($bookId);

        if ($book === null || $book->getOwnerId() !== $ownerId) {
            return false;
        }

        $deleted = $this->bookManager->deleteForOwner($bookId, $ownerId);

        if ($deleted) {
            $this->imageService->deleteUploadedImage($book->getImagePath());
        }

        return $deleted;
    }

    public function updateBookStatus(int $ownerId, int $bookId, string $status): bool
    {
        if (!isset(self::STATUSES[$status])) {
            return false;
        }

        $book = Livre::GetById($bookId);

        if ($book === null || $book->getOwnerId() !== $ownerId) {
            return false;
        }

        if ($book->getStatus() === $status) {
            return true;
        }

        return $this->bookManager->updateStatusForOwner($bookId, $ownerId, $status);
    }

    /** @return array{array{title: string, author: string, description: string, status: string}, string[]} */
    private function validateBookData(array $data): array
    {
        $values = [
            'title' => isset($data['title']) && is_string($data['title']) ? trim($data['title']) : '',
            'author' => isset($data['author']) && is_string($data['author']) ? trim($data['author']) : '',
            'description' => isset($data['description']) && is_string($data['description']) ? trim($data['description']) : '',
            'status' => isset($data['status']) && is_string($data['status']) ? $data['status'] : 'available',
        ];
        $errors = [];
        $titleLength = function_exists('mb_strlen') ? mb_strlen($values['title'], 'UTF-8') : strlen($values['title']);
        $authorLength = function_exists('mb_strlen') ? mb_strlen($values['author'], 'UTF-8') : strlen($values['author']);
        $descriptionLength = function_exists('mb_strlen') ? mb_strlen($values['description'], 'UTF-8') : strlen($values['description']);

        if ($titleLength < 1 || $titleLength > 180) {
            $errors[] = 'Le titre doit contenir entre 1 et 180 caractères.';
        }

        if ($authorLength < 1 || $authorLength > 160) {
            $errors[] = 'Le nom de l’auteur doit contenir entre 1 et 160 caractères.';
        }

        if ($descriptionLength > 16000) {
            $errors[] = 'La description ne doit pas dépasser 16 000 caractères.';
        }

        if (!isset(self::STATUSES[$values['status']])) {
            $errors[] = 'Choisis un statut de disponibilité valide.';
        }

        return [$values, $errors];
    }
}
