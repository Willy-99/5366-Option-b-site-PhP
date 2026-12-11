<?php

final class MessageManager extends AbstractEntityManager
{
    /** @return Conversation[] */
    public function getConversationsForUser(int $userId): array
    {
        $sql = <<<'SQL'
            SELECT
                c.id,
                c.book_id,
                COALESCE(b.title, 'Livre supprimé') AS book_title,
                CASE WHEN c.user_one_id = :current_user_for_id THEN u2.id ELSE u1.id END AS other_user_id,
                CASE WHEN c.user_one_id = :current_user_for_pseudo THEN u2.pseudo ELSE u1.pseudo END AS other_pseudo,
                CASE WHEN c.user_one_id = :current_user_for_avatar THEN u2.avatar_path ELSE u1.avatar_path END AS other_avatar_path,
                COALESCE(last_message.body, '') AS last_message,
                last_message.created_at AS last_message_at,
                (
                    SELECT COUNT(*)
                    FROM messages AS unread
                    WHERE unread.conversation_id = c.id
                      AND unread.sender_id <> :unread_user_id
                      AND unread.read_at IS NULL
                ) AS unread_count
            FROM conversations AS c
            LEFT JOIN books AS b ON b.id = c.book_id
            INNER JOIN users AS u1 ON u1.id = c.user_one_id
            INNER JOIN users AS u2 ON u2.id = c.user_two_id
            LEFT JOIN messages AS last_message ON last_message.id = (
                SELECT m.id FROM messages AS m
                WHERE m.conversation_id = c.id
                ORDER BY m.created_at DESC, m.id DESC
                LIMIT 1
            )
            WHERE c.user_one_id = :filter_user_one OR c.user_two_id = :filter_user_two
            ORDER BY last_message.created_at DESC, c.id DESC
            SQL;

        $statement = $this->db->query($sql, [
            'current_user_for_id' => $userId,
            'current_user_for_pseudo' => $userId,
            'current_user_for_avatar' => $userId,
            'filter_user_one' => $userId,
            'filter_user_two' => $userId,
            'unread_user_id' => $userId,
        ]);
        $conversations = [];

        while ($data = $statement->fetch()) {
            $conversations[] = new Conversation($data);
        }

        return $conversations;
    }

    public function getConversationForUser(int $conversationId, int $userId): ?Conversation
    {
        $sql = <<<'SQL'
            SELECT
                c.id,
                c.book_id,
                COALESCE(b.title, 'Livre supprimé') AS book_title,
                CASE WHEN c.user_one_id = :current_user_for_id THEN u2.id ELSE u1.id END AS other_user_id,
                CASE WHEN c.user_one_id = :current_user_for_pseudo THEN u2.pseudo ELSE u1.pseudo END AS other_pseudo,
                CASE WHEN c.user_one_id = :current_user_for_avatar THEN u2.avatar_path ELSE u1.avatar_path END AS other_avatar_path,
                COALESCE(last_message.body, '') AS last_message,
                last_message.created_at AS last_message_at,
                0 AS unread_count
            FROM conversations AS c
            LEFT JOIN books AS b ON b.id = c.book_id
            INNER JOIN users AS u1 ON u1.id = c.user_one_id
            INNER JOIN users AS u2 ON u2.id = c.user_two_id
            LEFT JOIN messages AS last_message ON last_message.id = (
                SELECT m.id FROM messages AS m
                WHERE m.conversation_id = c.id
                ORDER BY m.created_at DESC, m.id DESC
                LIMIT 1
            )
            WHERE c.id = :conversation_id
              AND (c.user_one_id = :filter_user_one OR c.user_two_id = :filter_user_two)
            LIMIT 1
            SQL;

        $statement = $this->db->query($sql, [
            'current_user_for_id' => $userId,
            'current_user_for_pseudo' => $userId,
            'current_user_for_avatar' => $userId,
            'filter_user_one' => $userId,
            'filter_user_two' => $userId,
            'conversation_id' => $conversationId,
        ]);
        $data = $statement->fetch();

        return $data === false ? null : new Conversation($data);
    }

    public function getConversationByBookAndUsers(int $bookId, int $userOneId, int $userTwoId): ?Conversation
    {
        [$firstUserId, $secondUserId] = $this->sortUserIds($userOneId, $userTwoId);
        $statement = $this->db->query(
            'SELECT id FROM conversations WHERE book_id = :book_id AND user_one_id = :user_one AND user_two_id = :user_two LIMIT 1',
            ['book_id' => $bookId, 'user_one' => $firstUserId, 'user_two' => $secondUserId]
        );
        $data = $statement->fetch();

        return $data === false ? null : $this->getConversationForUser((int) $data['id'], $userOneId);
    }

    /** @return Message[] */
    public function getMessages(int $conversationId): array
    {
        $sql = <<<'SQL'
            SELECT m.id, m.conversation_id, m.sender_id, u.pseudo AS sender_pseudo,
                   u.avatar_path AS sender_avatar_path,
                   m.body, m.created_at, m.read_at
            FROM messages AS m
            INNER JOIN users AS u ON u.id = m.sender_id
            WHERE m.conversation_id = :conversation_id
            ORDER BY m.created_at ASC, m.id ASC
            SQL;
        $statement = $this->db->query($sql, ['conversation_id' => $conversationId]);
        $messages = [];

        while ($data = $statement->fetch()) {
            $messages[] = new Message($data);
        }

        return $messages;
    }

    public function createOrReuseConversation(int $bookId, int $senderId, int $recipientId, string $body): int
    {
        [$firstUserId, $secondUserId] = $this->sortUserIds($senderId, $recipientId);
        $pdo = $this->db->getPDO();
        $pdo->beginTransaction();

        try {
            $statement = $this->db->query(
                <<<'SQL'
                    INSERT INTO conversations (book_id, user_one_id, user_two_id)
                    VALUES (:book_id, :user_one, :user_two)
                    ON DUPLICATE KEY UPDATE id = LAST_INSERT_ID(id)
                    SQL,
                ['book_id' => $bookId, 'user_one' => $firstUserId, 'user_two' => $secondUserId]
            );
            unset($statement);
            $conversationId = (int) $pdo->lastInsertId();

            $this->db->query(
                'INSERT INTO messages (conversation_id, sender_id, body) VALUES (:conversation_id, :sender_id, :body)',
                ['conversation_id' => $conversationId, 'sender_id' => $senderId, 'body' => $body]
            );

            $pdo->commit();

            return $conversationId;
        } catch (Throwable $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            throw $exception;
        }
    }

    public function addMessage(int $conversationId, int $senderId, string $body): void
    {
        $this->db->query(
            'INSERT INTO messages (conversation_id, sender_id, body) VALUES (:conversation_id, :sender_id, :body)',
            ['conversation_id' => $conversationId, 'sender_id' => $senderId, 'body' => $body]
        );
    }

    public function markReceivedMessagesAsRead(int $conversationId, int $userId): void
    {
        $this->db->query(
            'UPDATE messages SET read_at = NOW() WHERE conversation_id = :conversation_id AND sender_id <> :user_id AND read_at IS NULL',
            ['conversation_id' => $conversationId, 'user_id' => $userId]
        );
    }

    public function getUnreadCount(int $userId): int
    {
        $statement = $this->db->query(
            <<<'SQL'
                SELECT COUNT(*) AS unread_count
                FROM messages AS m
                INNER JOIN conversations AS c ON c.id = m.conversation_id
                WHERE (c.user_one_id = :user_one OR c.user_two_id = :user_two)
                  AND m.sender_id <> :sender_id
                  AND m.read_at IS NULL
                SQL,
            ['user_one' => $userId, 'user_two' => $userId, 'sender_id' => $userId]
        );
        $data = $statement->fetch();

        return (int) ($data['unread_count'] ?? 0);
    }

    /** @return array{int, int} */
    private function sortUserIds(int $firstId, int $secondId): array
    {
        return $firstId < $secondId ? [$firstId, $secondId] : [$secondId, $firstId];
    }
}
