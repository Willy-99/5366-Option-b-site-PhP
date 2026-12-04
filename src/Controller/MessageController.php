<?php

declare(strict_types=1);

final class MessageController
{
    private MessageService $messageService;
    private UserService $userService;
    private CsrfService $csrfService;

    public function __construct()
    {
        $this->messageService = new MessageService();
        $this->userService = new UserService();
        $this->csrfService = new CsrfService();
    }

    public function showInbox(): void
    {
        $userId = filter_var($_SESSION['user_id'] ?? null, FILTER_VALIDATE_INT);

        if ($userId === false || $userId === null || $userId < 1) {
            $recipientId = $this->positiveInt($_GET['destinataire_id'] ?? null);
            $bookId = $this->positiveInt($_GET['livre_id'] ?? null);

            if ($recipientId !== null && $bookId !== null) {
                $_SESSION['pending_message_context'] = [
                    'destinataire_id' => $recipientId,
                    'livre_id' => $bookId,
                ];
            }

            $this->redirect('index.php?page=connexion');
        }

        $user = $this->userService->getUserById((int) $userId);

        if ($user === null) {
            unset($_SESSION['user_id']);
            $this->redirect('index.php?page=connexion');
        }

        $errors = [];
        $messageBody = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $messageBody = isset($_POST['message']) && is_string($_POST['message']) ? $_POST['message'] : '';

            if (!$this->csrfService->isValid($_POST['csrf_token'] ?? null)) {
                $errors[] = 'Le formulaire a expiré. Recharge la page et réessaie.';
            } else {
                $result = $this->messageService->sendMessage((int) $userId, $_POST);
                $errors = $result['errors'];

                if ($result['conversationId'] !== null) {
                    $this->redirect('index.php?page=messagerie&conversation_id=' . $result['conversationId']);
                }
            }
        }

        $selectionData = $_SERVER['REQUEST_METHOD'] === 'POST' ? $_POST : $_GET;
        $conversationId = $this->positiveInt($selectionData['conversation_id'] ?? null);
        $conversation = null;
        $recipient = null;
        $book = null;
        $messages = [];

        if ($conversationId !== null) {
            $conversation = $this->messageService->getConversation($conversationId, (int) $userId);

            if ($conversation === null) {
                http_response_code(404);
                (new View('Conversation introuvable - TomTroc', 'messagerie'))->render('errors/not-found');
                return;
            }

            $this->messageService->markAsRead($conversationId, (int) $userId);
            $messages = $this->messageService->getMessages($conversationId);
        } else {
            $recipientId = $this->positiveInt($selectionData['destinataire_id'] ?? null);
            $bookId = $this->positiveInt($selectionData['livre_id'] ?? null);

            if ($recipientId !== null && $bookId !== null) {
                $context = $this->messageService->getNewConversationContext((int) $userId, $recipientId, $bookId);

                if ($context === null) {
                    http_response_code(404);
                    (new View('Conversation introuvable - TomTroc', 'messagerie'))->render('errors/not-found');
                    return;
                }

                $recipient = $context['recipient'];
                $book = $context['book'];
                $conversation = $context['conversation'];

                if ($conversation !== null) {
                    $this->messageService->markAsRead($conversation->getId(), (int) $userId);
                    $messages = $this->messageService->getMessages($conversation->getId());
                }
            }
        }

        $view = new View('Messagerie - TomTroc', 'messagerie');
        $view->render('messages/inbox', [
            'user' => $user,
            'conversations' => $this->messageService->getConversations((int) $userId),
            'conversation' => $conversation,
            'recipient' => $recipient,
            'book' => $book,
            'messages' => $messages,
            'errors' => $errors,
            'messageBody' => $messageBody,
            'csrfToken' => $this->csrfService->getToken(),
            'messageUnreadCount' => $this->messageService->getUnreadCount((int) $userId),
        ]);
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
