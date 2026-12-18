<?php

final class BookImageService
{
    private const MAX_FILE_SIZE = 5242880;

    /** @return array{path: string|null, error: string|null} */
    public function store(array $file, string $category = 'books'): array
    {
        if (!in_array($category, ['books', 'avatars'], true)) {
            return ['path' => null, 'error' => 'Le dossier de destination de l’image est invalide.'];
        }

        $uploadError = $file['error'] ?? UPLOAD_ERR_NO_FILE;

        if ($uploadError === UPLOAD_ERR_NO_FILE) {
            return ['path' => null, 'error' => null];
        }

        if ($uploadError !== UPLOAD_ERR_OK || !isset($file['tmp_name'], $file['size'])) {
            return ['path' => null, 'error' => 'Le transfert de l’image a échoué. Réessaie.'];
        }

        if ((int) $file['size'] > self::MAX_FILE_SIZE) {
            return ['path' => null, 'error' => 'L’image ne doit pas dépasser 5 Mo.'];
        }

        $fileInfo = new finfo(FILEINFO_MIME_TYPE);
        $mimeType = $fileInfo->file($file['tmp_name']);
        $allowedTypes = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/gif' => 'gif',
            'image/webp' => 'webp',
        ];

        if (!isset($allowedTypes[$mimeType])) {
            return ['path' => null, 'error' => 'Choisis une image JPG, PNG, GIF ou WebP.'];
        }

        $relativeDirectory = 'public/uploads/' . $category;
        $absoluteDirectory = dirname(__DIR__) . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $relativeDirectory);

        if (!is_dir($absoluteDirectory) && !mkdir($absoluteDirectory, 0775, true) && !is_dir($absoluteDirectory)) {
            return ['path' => null, 'error' => 'Le dossier de réception des images ne peut pas être créé.'];
        }

        $fileName = bin2hex(random_bytes(16)) . '.' . $allowedTypes[$mimeType];
        $destination = $absoluteDirectory . DIRECTORY_SEPARATOR . $fileName;

        if (!move_uploaded_file($file['tmp_name'], $destination)) {
            return ['path' => null, 'error' => 'L’image n’a pas pu être enregistrée.'];
        }

        return ['path' => $relativeDirectory . '/' . $fileName, 'error' => null];
    }

    public function deleteUploadedImage(?string $relativePath): void
    {
        $uploadPrefix = 'public/uploads/';

        if ($relativePath === null || !str_starts_with($relativePath, $uploadPrefix)) {
            return;
        }

        $projectRoot = realpath(dirname(__DIR__));
        $uploadDirectory = realpath(dirname(__DIR__) . '/public/uploads');
        $filePath = realpath(dirname(__DIR__) . '/' . $relativePath);

        if (
            $projectRoot === false || $uploadDirectory === false || $filePath === false
            || !str_starts_with($filePath, $uploadDirectory . DIRECTORY_SEPARATOR)
            || !is_file($filePath)
        ) {
            return;
        }

        unlink($filePath);
    }
}
