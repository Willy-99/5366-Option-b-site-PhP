<?php

final class Conversation extends AbstractEntity
{
    private ?int $bookId = null;
    private string $bookTitle = '';
    private int $otherUserId = 0;
    private string $otherPseudo = '';
    private ?string $otherAvatarPath = null;
    private string $lastMessage = '';
    private ?string $lastMessageAt = null;
    private int $unreadCount = 0;

    public function setBookId(?string $bookId): void
    {
        if ($bookId === null) {
            $this->bookId = null;
            return;
        }

        $this->bookId = (int) $bookId;
    }

    public function getBookId(): ?int
    { 
        return $this->bookId;
    }
    public function setBookTitle(?string $bookTitle): void
    { 
        $this->bookTitle = $bookTitle ?? ''; 
    }
    public function getBookTitle(): string 
    {
        return $this->bookTitle; 
    }
    public function setOtherUserId(int|string $otherUserId): void
    { 
        $this->otherUserId = (int) $otherUserId;
    }
    public function getOtherUserId(): int
    { 
        return $this->otherUserId;
}
    public function setOtherPseudo(?string $otherPseudo): void
    { 
        $this->otherPseudo = $otherPseudo ?? ''; 
    }
    public function getOtherPseudo(): string
    { 
        return $this->otherPseudo;
    }
    
    public function setOtherAvatarPath(?string $otherAvatarPath): void
    { 
        $this->otherAvatarPath = $otherAvatarPath; 
    }
    public function getOtherAvatarPath(): ?string
    { 
        return $this->otherAvatarPath; 
    }
    public function setLastMessage(?string $lastMessage): void
    { 
        $this->lastMessage = $lastMessage ?? '';
    }
    public function getLastMessage(): string
    { 
        return $this->lastMessage; 
    }
    public function setLastMessageAt(?string $lastMessageAt): void
    { 
        $this->lastMessageAt = $lastMessageAt; 
    }
    public function getLastMessageAt(): ?string
    { 
        return $this->lastMessageAt; 
    }
    public function setUnreadCount(int|string $unreadCount): void
    { 
        $this->unreadCount = (int) $unreadCount; 
    }
    public function getUnreadCount(): int
    { 
        return $this->unreadCount; 
    }
}
