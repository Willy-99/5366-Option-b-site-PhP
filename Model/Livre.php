<?php

final class Livre extends AbstractEntity
{
    private int $ownerId = -1;
    private string $title = '';
    private string $author = '';
    private string $genre = '';
    private ?string $description = null;
    private ?string $imagePath = null;
    private string $coverColor = 'sage';
    private string $status = 'available';
    private ?string $publishedAt = null;
    private string $sellerPseudo = '';
    private ?string $sellerAvatarPath = null;
    private ?string $sellerCreatedAt = null;
    private int $sellerBookCount = 0;
    private bool $available = true;

    /** Recherche un livre par son identifiant et retourne null si l'id est invalide ou absent. */
    public static function GetById(mixed $identifiant): ?self
    {
        if (!is_int($identifiant) && !is_string($identifiant)) {
            return null;
        }

        $id = filter_var($identifiant, FILTER_VALIDATE_INT);

        if ($id === false || $id < 1) {
            return null;
        }

        return (new LivreManager())->getLivreById($id);
    }

    public function setOwnerId(int|string $ownerId): void
    {
        $this->ownerId = (int) $ownerId;
    }

    public function getOwnerId(): int
    {
        return $this->ownerId;
    }

    public function setTitle(string $title): void
    {
        $this->title = $title;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function setAuthor(string $author): void
    {
        $this->author = $author;
    }

    public function getAuthor(): string
    {
        return $this->author;
    }

    public function setGenre(string $genre): void
    {
        $this->genre = $genre;
    }

    public function getGenre(): string
    {
        return $this->genre;
    }

    public function setDescription(?string $description): void
    {
        $this->description = $description;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setImagePath(?string $imagePath): void
    {
        $this->imagePath = $imagePath;
    }

    public function getImagePath(): ?string
    {
        return $this->imagePath;
    }

    public function setCoverColor(string $coverColor): void
    {
        $this->coverColor = $coverColor;
    }

    public function setStatus(string $status): void
    {
        $this->status = $status;
        $this->available = $status === 'available';
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function setPublishedAt(?string $publishedAt): void
    {
        $this->publishedAt = $publishedAt;
    }

    public function getPublishedAt(): ?string
    {
        return $this->publishedAt;
    }

    public function getCoverColor(): string
    {
        return $this->coverColor;
    }

    public function setSellerPseudo(string $sellerPseudo): void
    {
        $this->sellerPseudo = $sellerPseudo;
    }

    public function getSellerPseudo(): string
    {
        return $this->sellerPseudo;
    }

    public function setSellerAvatarPath(?string $sellerAvatarPath): void
    {
        $this->sellerAvatarPath = $sellerAvatarPath;
    }

    public function getSellerAvatarPath(): ?string
    {
        return $this->sellerAvatarPath;
    }

    public function setSellerCreatedAt(?string $sellerCreatedAt): void
    {
        $this->sellerCreatedAt = $sellerCreatedAt;
    }

    public function getSellerCreatedAt(): ?string
    {
        return $this->sellerCreatedAt;
    }

    public function setSellerBookCount(int|string $sellerBookCount): void
    {
        $this->sellerBookCount = (int) $sellerBookCount;
    }

    public function getSellerBookCount(): int
    {
        return $this->sellerBookCount;
    }

    public function setIsAvailable(bool|int|string $available): void
    {
        $this->available = (bool) $available;

        if ($this->available) {
            $this->status = 'available';
        } elseif ($this->status === 'available') {
            $this->status = 'unavailable';
        }
    }

    public function isAvailable(): bool
    {
        return $this->status === 'available';
    }
}
