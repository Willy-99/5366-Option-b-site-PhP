<?php

final class Message extends AbstractEntity
{
    private int $conversationId = 0;
    private int $senderId = 0;
    private string $senderPseudo = '';
    private ?string $senderAvatarPath = null;
    private string $body = '';
    private ?string $createdAt = null;
    private ?string $readAt = null;

    public function setConversationId(int|string $conversationId): void
    {
        $this->conversationId = (int) $conversationId;
    }
    public function getConversationId(): int
    {
        return $this->conversationId;
    }
    public function setSenderId(int|string $senderId): void
    {
        $this->senderId = (int) $senderId;
    }
    public function getSenderId(): int
    {
        return $this->senderId;
    }
    public function setSenderPseudo(?string $senderPseudo): void
    {
        $this->senderPseudo = $senderPseudo ?? '';
    }
    public function getSenderPseudo(): string
    {
        return $this->senderPseudo;
    }
    public function setSenderAvatarPath(?string $senderAvatarPath): void
    {
        $this->senderAvatarPath = $senderAvatarPath;
    }
    public function getSenderAvatarPath(): ?string
    {
        return $this->senderAvatarPath;
    }
    public function setBody(string $body): void
    {
        $this->body = $body;
    }
    public function getBody(): string
    {
        return $this->body;
    }
    public function setCreatedAt(?string $createdAt): void
    {
        $this->createdAt = $createdAt;
    }
    public function getCreatedAt(): ?string
    {
        return $this->createdAt;
    }
    public function setReadAt(?string $readAt): void
    {
        $this->readAt = $readAt;
    }
    public function getReadAt(): ?string
    {
        return $this->readAt;
    }
}
