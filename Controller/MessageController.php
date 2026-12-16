<?php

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
        $user = $this->getCurrentUserOrRedirect();
        $userId = $user->getId();
        $formResult = $this->handleSubmittedMessage($userId);
        $selectionData = $_SERVER['REQUEST_METHOD'] === 'POST' ? $_POST : $_GET;
        $selection = $this->loadConversationSelection($userId, $selectionData);

        if ($selection === null) {
            $this->renderConversationNotFound();
            return;
        }

        $conversations = $this->messageService->getConversations($userId);
        $demoConversations = $conversations === [] ? $this->messageService->getDemoConversations() : [];

        // À l'ouverture sans fil demandé, afficher la conversation la plus récente.
        // Sur mobile, la vue conserve l'historique en premier ; le fil s'ouvre au clic.
        if (
            $_SERVER['REQUEST_METHOD'] === 'GET'
            && $selection['conversation'] === null
            && $selection['recipient'] === null
            && $selection['book'] === null
            && $conversations !== []
        ) {
            $latestConversation = $conversations[0];
            $selection['conversation'] = $this->messageService->getConversation($latestConversation->getId(), $userId);

            if ($selection['conversation'] !== null) {
                $latestConversationId = $selection['conversation']->getId();
                $this->messageService->markAsRead($latestConversationId, $userId);
                $selection['messages'] = $this->messageService->getMessages($latestConversationId);
            }
        }

        $demoKey = isset($_GET['demo_conversation']) && is_string($_GET['demo_conversation'])
            ? $_GET['demo_conversation']
            : '';
        $demoConversation = $demoConversations !== []
            ? ($demoKey === '' ? $demoConversations[0] : $this->messageService->getDemoConversation($demoKey))
            : null;

        $this->renderInbox(
            $user,
            $selection,
            $formResult['errors'],
            $formResult['messageBody'],
            $conversations,
            $demoConversations,
            $demoConversation
        );
    }

    private function getCurrentUserOrRedirect(): User
    {
        $userId = $this->positiveInt($_SESSION['user_id'] ?? null);

        if ($userId === null) {
            $this->preservePendingMessageContext();
            $this->redirect('index.php?page=connexion');
        }

        $user = $this->userService->getUserById($userId);

        if ($user === null) {
            unset($_SESSION['user_id']);
            $this->redirect('index.php?page=connexion');
        }

        return $user;
    }

    private function preservePendingMessageContext(): void
    {
        $recipientId = $this->positiveInt($_GET['destinataire_id'] ?? null);
        $bookId = $this->positiveInt($_GET['livre_id'] ?? null);

        if ($recipientId !== null && $bookId !== null) {
            $_SESSION['pending_message_context'] = [
                'destinataire_id' => $recipientId,
                'livre_id' => $bookId,
            ];
        }
    }

    /** @return array{errors: string[], messageBody: string} */
    private function handleSubmittedMessage(int $userId): array
    {
        $errors = [];
        $messageBody = '';

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return ['errors' => $errors, 'messageBody' => $messageBody];
        }

        $messageBody = isset($_POST['message']) && is_string($_POST['message']) ? $_POST['message'] : '';

        if (!$this->csrfService->isValid($_POST['csrf_token'] ?? null)) {
            $errors[] = 'Le formulaire a expiré. Recharge la page et réessaie.';
        } else {
            $result = $this->messageService->sendMessage($userId, $_POST);
            $errors = $result['errors'];

            if ($result['conversationId'] !== null) {
                $this->redirect('index.php?page=messagerie&conversation_id=' . $result['conversationId']);
            }
        }

        return ['errors' => $errors, 'messageBody' => $messageBody];
    }

    /**
     * @return array{conversation: Conversation|null, recipient: User|null, book: Livre|null, messages: Message[]}|null
     */
    private function loadConversationSelection(int $userId, array $selectionData): ?array
    {
        $conversationId = $this->positiveInt($selectionData['conversation_id'] ?? null);

        if ($conversationId !== null) {
            $conversation = $this->messageService->getConversation($conversationId, $userId);

            if ($conversation === null) {
                return null;
            }

            $this->messageService->markAsRead($conversationId, $userId);

            return [
                'conversation' => $conversation,
                'recipient' => null,
                'book' => null,
                'messages' => $this->messageService->getMessages($conversationId),
            ];
        }

        $recipientId = $this->positiveInt($selectionData['destinataire_id'] ?? null);
        $bookId = $this->positiveInt($selectionData['livre_id'] ?? null);
        $selection = [
            'conversation' => null,
            'recipient' => null,
            'book' => null,
            'messages' => [],
        ];

        if ($recipientId === null || $bookId === null) {
            return $selection;
        }

        $context = $this->messageService->getNewConversationContext($userId, $recipientId, $bookId);

        if ($context === null) {
            return null;
        }

        $selection['recipient'] = $context['recipient'];
        $selection['book'] = $context['book'];
        $selection['conversation'] = $context['conversation'];

        if ($selection['conversation'] !== null) {
            $conversationId = $selection['conversation']->getId();
            $this->messageService->markAsRead($conversationId, $userId);
            $selection['messages'] = $this->messageService->getMessages($conversationId);
        }

        return $selection;
    }

    /** @param array{conversation: Conversation|null, recipient: User|null, book: Livre|null, messages: Message[]} $selection */
    private function renderInbox(
        User $user,
        array $selection,
        array $errors,
        string $messageBody,
        array $conversations,
        array $demoConversations,
        ?array $demoConversation
    ): void
    {
        $view = new View('Messagerie - TomTroc', 'messagerie');
        $view->render('messages/inbox', [
            'user' => $user,
            'conversations' => $conversations,
            'demoConversations' => $demoConversations,
            'demoConversation' => $demoConversation,
            'conversation' => $selection['conversation'],
            'recipient' => $selection['recipient'],
            'book' => $selection['book'],
            'messages' => $selection['messages'],
            'errors' => $errors,
            'messageBody' => $messageBody,
            'csrfToken' => $this->csrfService->getToken(),
            'messageUnreadCount' => $this->messageService->getUnreadCount($user->getId()),
        ]);
    }

    private function renderConversationNotFound(): void
    {
        http_response_code(404);
        (new View('Conversation introuvable - TomTroc', 'messagerie'))->render('errors/not-found');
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
