<?php

final class MessageService
{
    private MessageManager $messageManager;
    private UserService $userService;

    public function __construct()
    {
        $this->messageManager = new MessageManager();
        $this->userService = new UserService();
    }

    /** @return Conversation[] */
    public function getConversations(int $userId): array
    {
        return $this->messageManager->getConversationsForUser($userId);
    }

    /**
     * Exemples d'affichage utilisés lorsque le compte n'a encore aucune conversation.
     * Ces entrées sont fictives et ne sont jamais enregistrées dans la base.
     * @return array<int, array{key: string, pseudo: string, avatarPath: string, time: string, lastMessage: string}>
     */
    public function getDemoConversations(): array
    {
        return [
            [
                'key' => 'alexlecture',
                'pseudo' => 'Alexlecture',
                'avatarPath' => 'public/images/avatar_04.jpg',
                'time' => '15:43',
                'lastMessage' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor',
            ],
            [
                'key' => 'nathalire',
                'pseudo' => 'Nathalire',
                'avatarPath' => 'public/images/avatar_05.jpg',
                'time' => '20.08',
                'lastMessage' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor',
            ],
            [
                'key' => 'sas634',
                'pseudo' => 'Sas634',
                'avatarPath' => 'public/images/avatar_06.jpeg',
                'time' => '15.08',
                'lastMessage' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor',
            ],
        ];
    }

    /** @return array{key: string, pseudo: string, avatarPath: string, time: string, lastMessage: string}|null */
    public function getDemoConversation(string $key): ?array
    {
        foreach ($this->getDemoConversations() as $conversation) {
            if ($conversation['key'] === $key) {
                return $conversation;
            }
        }

        return null;
    }

    public function getConversation(int $conversationId, int $userId): ?Conversation
    {
        return $this->messageManager->getConversationForUser($conversationId, $userId);
    }

    /** @return Message[] */
    public function getMessages(int $conversationId): array
    {
        return $this->messageManager->getMessages($conversationId);
    }

    /**
     * Vérifie qu'un nouveau fil concerne bien le propriétaire du livre.
     * @return array{recipient: User, book: Livre, conversation: Conversation|null}|null
     */
    public function getNewConversationContext(int $senderId, int $recipientId, int $bookId): ?array
    {
        if ($senderId === $recipientId) {
            return null;
        }

        $recipient = $this->userService->getUserById($recipientId);
        $book = Livre::GetById($bookId);

        if ($recipient === null || $book === null || $book->getOwnerId() !== $recipientId) {
            return null;
        }

        return [
            'recipient' => $recipient,
            'book' => $book,
            'conversation' => $this->messageManager->getConversationByBookAndUsers($bookId, $senderId, $recipientId),
        ];
    }

    /** @return array{conversationId: int|null, errors: string[]} */
    public function sendMessage(int $senderId, array $data): array
    {
        $body = trim(isset($data['message']) && is_string($data['message']) ? $data['message'] : '');
        $length = function_exists('mb_strlen') ? mb_strlen($body, 'UTF-8') : strlen($body);

        if ($length < 1 || $length > 4000) {
            return ['conversationId' => null, 'errors' => ['Le message doit contenir entre 1 et 4 000 caractères.']];
        }

        $conversationId = $this->positiveInt($data['conversation_id'] ?? null);

        if ($conversationId !== null) {
            $conversation = $this->messageManager->getConversationForUser($conversationId, $senderId);

            if ($conversation === null) {
                return ['conversationId' => null, 'errors' => ['Cette conversation n’existe pas ou ne vous appartient pas.']];
            }

            $this->messageManager->addMessage($conversationId, $senderId, $body);

            return ['conversationId' => $conversationId, 'errors' => []];
        }

        $recipientId = $this->positiveInt($data['destinataire_id'] ?? null);
        $bookId = $this->positiveInt($data['livre_id'] ?? null);

        if ($recipientId === null || $bookId === null) {
            return ['conversationId' => null, 'errors' => ['Choisis un livre et son propriétaire avant d’envoyer un message.']];
        }

        $context = $this->getNewConversationContext($senderId, $recipientId, $bookId);

        if ($context === null) {
            return ['conversationId' => null, 'errors' => ['Le destinataire ou le livre demandé est introuvable.']];
        }

        $id = $this->messageManager->createOrReuseConversation($bookId, $senderId, $recipientId, $body);

        return ['conversationId' => $id, 'errors' => []];
    }

    public function markAsRead(int $conversationId, int $userId): void
    {
        $this->messageManager->markReceivedMessagesAsRead($conversationId, $userId);
    }

    public function getUnreadCount(int $userId): int
    {
        return $this->messageManager->getUnreadCount($userId);
    }

    private function positiveInt(mixed $value): ?int
    {
        $id = filter_var($value, FILTER_VALIDATE_INT);

        return $id !== false && $id !== null && $id > 0 ? $id : null;
    }
}
