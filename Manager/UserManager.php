<?php

final class UserManager extends AbstractEntityManager
{
    public function create(User $user): User
    {
        $sql = <<<'SQL'
            INSERT INTO users (pseudo, email, password_hash, avatar_path)
            VALUES (:pseudo, :email, :password_hash, :avatar_path)
            SQL;

        $this->db->query($sql, [
            'pseudo' => $user->getPseudo(),
            'email' => $user->getEmail(),
            'password_hash' => $user->getPasswordHash(),
            'avatar_path' => $user->getAvatarPath(),
        ]);

        $user->setId($this->db->getPDO()->lastInsertId());

        return $user;
    }

    public function getById(int $id): ?User
    {
        $sql = 'SELECT id, pseudo, email, password_hash, avatar_path, created_at FROM users WHERE id = :id LIMIT 1';
        $statement = $this->db->query($sql, ['id' => $id]);
        $data = $statement->fetch();

        return $data === false ? null : new User($data);
    }

    public function getPublicProfileById(int $id): ?User
    {
        $statement = $this->db->query(
            'SELECT id, pseudo, avatar_path, created_at FROM users WHERE id = :id LIMIT 1',
            ['id' => $id]
        );
        $data = $statement->fetch();

        return $data === false ? null : new User($data);
    }

    public function getByEmail(string $email): ?User
    {
        $sql = 'SELECT id, pseudo, email, password_hash, avatar_path, created_at FROM users WHERE email = :email LIMIT 1';
        $statement = $this->db->query($sql, ['email' => $email]);
        $data = $statement->fetch();

        return $data === false ? null : new User($data);
    }

    public function emailExists(string $email, int $exceptId = -1): bool
    {
        $sql = 'SELECT id FROM users WHERE email = :email AND id <> :except_id LIMIT 1';
        $statement = $this->db->query($sql, ['email' => $email, 'except_id' => $exceptId]);

        return $statement->fetch() !== false;
    }

    public function pseudoExists(string $pseudo, int $exceptId = -1): bool
    {
        $sql = 'SELECT id FROM users WHERE pseudo = :pseudo AND id <> :except_id LIMIT 1';
        $statement = $this->db->query($sql, ['pseudo' => $pseudo, 'except_id' => $exceptId]);

        return $statement->fetch() !== false;
    }

    public function update(User $user): void
    {
        $sql = <<<'SQL'
            UPDATE users
            SET pseudo = :pseudo,
                email = :email,
                password_hash = :password_hash,
                avatar_path = :avatar_path
            WHERE id = :id
            SQL;

        $this->db->query($sql, [
            'pseudo' => $user->getPseudo(),
            'email' => $user->getEmail(),
            'password_hash' => $user->getPasswordHash(),
            'avatar_path' => $user->getAvatarPath(),
            'id' => $user->getId(),
        ]);
    }

    public function delete(int $id): void
    {
        $this->db->query('DELETE FROM users WHERE id = :id', ['id' => $id]);
    }
}
