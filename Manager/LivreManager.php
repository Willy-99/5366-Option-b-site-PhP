<?php

final class LivreManager extends AbstractEntityManager
{
    /**
     * Récupère les quatre livres ajoutés le plus récemment.
     *
     * @return Livre[]
     */
    public function getLastLivres(): array
    {
        $sql = <<<'SQL'
            SELECT
                books.id,
                books.owner_id,
                books.title,
                books.author,
                books.genre,
                books.image_path,
                books.cover_color,
                books.status,
                books.is_available,
                books.published_at,
                users.pseudo AS seller_pseudo
            FROM books
            INNER JOIN users ON users.id = books.owner_id
            WHERE books.is_available = 1
            ORDER BY books.published_at DESC, books.id DESC
            LIMIT 4
            SQL;

        $statement = $this->db->query($sql);
        $livres = [];

        while ($data = $statement->fetch()) {
            $livres[] = new Livre($data);
        }

        return $livres;
    }

    /**
     * @return Livre[]
     */
    public function getAllLivres(string $searchTerm = ''): array
    {
        $sql = <<<'SQL'
            SELECT
                books.id,
                books.owner_id,
                books.title,
                books.author,
                books.genre,
                books.image_path,
                books.cover_color,
                books.status,
                books.is_available,
                books.published_at,
                users.pseudo AS seller_pseudo
            FROM books
            INNER JOIN users ON users.id = books.owner_id
            WHERE books.is_available = 1
            SQL;
        $parameters = [];

        if ($searchTerm !== '') {
            $sql .= ' AND books.title LIKE :title';
            $parameters['title'] = '%' . $searchTerm . '%';
        }

        $sql .= ' ORDER BY books.published_at DESC, books.id DESC';

        $statement = $this->db->query($sql, $parameters);
        $livres = [];

        while ($data = $statement->fetch()) {
            $livres[] = new Livre($data);
        }

        return $livres;
    }

    public function getLivreById(int $id): ?Livre
    {
        $sql = <<<'SQL'
            SELECT
                books.id,
                books.owner_id,
                books.title,
                books.author,
                books.genre,
                books.description,
                books.image_path,
                books.cover_color,
                books.status,
                books.is_available,
                users.pseudo AS seller_pseudo,
                users.avatar_path AS seller_avatar_path,
                users.created_at AS seller_created_at,
                (
                    SELECT COUNT(*)
                    FROM books AS owner_books
                    WHERE owner_books.owner_id = books.owner_id
                      AND owner_books.is_available = 1
                ) AS seller_book_count
            FROM books
            INNER JOIN users ON users.id = books.owner_id
            WHERE books.id = :id
            LIMIT 1
            SQL;

        $statement = $this->db->query($sql, ['id' => $id]);
        $data = $statement->fetch();

        return $data === false ? null : new Livre($data);
    }

    /** @return Livre[] */
    public function getBooksByOwnerId(int $ownerId, bool $availableOnly = false): array
    {
        $sql = <<<'SQL'
            SELECT books.id, books.owner_id, books.title, books.author, books.genre,
                   books.description, books.image_path, books.cover_color, books.status,
                   books.is_available, users.pseudo AS seller_pseudo
            FROM books
            INNER JOIN users ON users.id = books.owner_id
            WHERE books.owner_id = :owner_id
            SQL;

        if ($availableOnly) {
            $sql .= " AND books.status = 'available'";
        }

        $sql .= ' ORDER BY books.created_at DESC, books.id DESC';
        $statement = $this->db->query($sql, ['owner_id' => $ownerId]);
        $books = [];

        while ($data = $statement->fetch()) {
            $books[] = new Livre($data);
        }

        return $books;
    }

    public function create(Livre $book): Livre
    {
        $this->db->query(
            <<<'SQL'
                INSERT INTO books (owner_id, title, author, genre, description, image_path, cover_color, status, is_available)
                VALUES (:owner_id, :title, :author, :genre, :description, :image_path, :cover_color, :status, :is_available)
                SQL,
            [
                'owner_id' => $book->getOwnerId(),
                'title' => $book->getTitle(),
                'author' => $book->getAuthor(),
                'genre' => $book->getGenre(),
                'description' => $book->getDescription(),
                'image_path' => $book->getImagePath(),
                'cover_color' => $book->getCoverColor(),
                'status' => $book->getStatus(),
                'is_available' => $book->isAvailable() ? 1 : 0,
            ]
        );

        $book->setId($this->db->getPDO()->lastInsertId());

        return $book;
    }

    public function updateForOwner(Livre $book, int $ownerId): bool
    {
        $statement = $this->db->query(
            <<<'SQL'
                UPDATE books
                SET title = :title,
                    author = :author,
                    description = :description,
                    image_path = :image_path,
                    status = :status,
                    is_available = :is_available
                WHERE id = :id AND owner_id = :owner_id
                SQL,
            [
                'title' => $book->getTitle(),
                'author' => $book->getAuthor(),
                'description' => $book->getDescription(),
                'image_path' => $book->getImagePath(),
                'status' => $book->getStatus(),
                'is_available' => $book->isAvailable() ? 1 : 0,
                'id' => $book->getId(),
                'owner_id' => $ownerId,
            ]
        );

        return $statement->rowCount() > 0;
    }

    public function deleteForOwner(int $bookId, int $ownerId): bool
    {
        $statement = $this->db->query(
            'DELETE FROM books WHERE id = :id AND owner_id = :owner_id',
            ['id' => $bookId, 'owner_id' => $ownerId]
        );

        return $statement->rowCount() > 0;
    }

    public function updateStatusForOwner(int $bookId, int $ownerId, string $status): bool
    {
        $statement = $this->db->query(
            'UPDATE books SET status = :status, is_available = :is_available WHERE id = :id AND owner_id = :owner_id',
            [
                'status' => $status,
                'is_available' => $status === 'available' ? 1 : 0,
                'id' => $bookId,
                'owner_id' => $ownerId,
            ]
        );

        return $statement->rowCount() > 0;
    }
}
