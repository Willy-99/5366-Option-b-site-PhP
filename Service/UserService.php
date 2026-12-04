<?php

final class UserService
{
    private UserManager $userManager;

    public function __construct()
    {
        $this->userManager = new UserManager();
    }

    /**
     * Crée un compte après validation des champs du formulaire.
     * @return array{user: User|null, errors: string[]}
     */
    public function register(array $data): array
    {
        $pseudo = trim($this->formString($data, 'pseudo'));
        $email = strtolower(trim($this->formString($data, 'email')));
        $password = $this->formString($data, 'password');
        $passwordConfirmation = $this->formString($data, 'password_confirmation');
        $errors = $this->validateIdentity($pseudo, $email);

        if ($this->passwordLength($password) < 8) {
            $errors[] = 'Le mot de passe doit contenir au moins 8 caractères.';
        }

        if ($password !== $passwordConfirmation) {
            $errors[] = 'Les deux mots de passe ne correspondent pas.';
        }

        if ($pseudo !== '' && $this->userManager->pseudoExists($pseudo)) {
            $errors[] = 'Ce pseudo est déjà utilisé.';
        }

        if ($email !== '' && $this->userManager->emailExists($email)) {
            $errors[] = 'Cette adresse e-mail est déjà associée à un compte.';
        }

        if ($errors !== []) {
            return ['user' => null, 'errors' => $errors];
        }

        $user = new User();
        $user->setPseudo($pseudo);
        $user->setEmail($email);
        $user->setPasswordHash(password_hash($password, PASSWORD_DEFAULT));

        return ['user' => $this->userManager->create($user), 'errors' => []];
    }

    public function authenticate(string $email, string $password): ?User
    {
        $user = $this->userManager->getByEmail(strtolower(trim($email)));

        if ($user === null || !password_verify($password, $user->getPasswordHash())) {
            return null;
        }

        return $user;
    }

    public function getUserById(int $id): ?User
    {
        return $this->userManager->getById($id);
    }

    public function getPublicProfileById(int $id): ?User
    {
        return $this->userManager->getPublicProfileById($id);
    }

    public function updateAvatar(int $id, string $avatarPath): ?User
    {
        $user = $this->userManager->getById($id);

        if ($user === null) {
            return null;
        }

        $user->setAvatarPath($avatarPath);
        $this->userManager->update($user);

        return $user;
    }

    /**
     * Met à jour le pseudo, l'adresse e-mail et, si fourni, le mot de passe.
     * @return array{user: User|null, errors: string[]}
     */
    public function updateProfile(int $id, array $data): array
    {
        $user = $this->userManager->getById($id);

        if ($user === null) {
            return ['user' => null, 'errors' => ['Ce compte n’existe plus.']];
        }

        $pseudo = trim($this->formString($data, 'pseudo'));
        $email = strtolower(trim($this->formString($data, 'email')));
        $newPassword = $this->formString($data, 'new_password');
        $passwordConfirmation = $this->formString($data, 'new_password_confirmation');
        $errors = $this->validateIdentity($pseudo, $email);

        if ($pseudo !== '' && $this->userManager->pseudoExists($pseudo, $id)) {
            $errors[] = 'Ce pseudo est déjà utilisé.';
        }

        if ($email !== '' && $this->userManager->emailExists($email, $id)) {
            $errors[] = 'Cette adresse e-mail est déjà associée à un compte.';
        }

        if ($newPassword !== '') {
            if ($this->passwordLength($newPassword) < 8) {
                $errors[] = 'Le nouveau mot de passe doit contenir au moins 8 caractères.';
            }

            if ($passwordConfirmation !== '' && $newPassword !== $passwordConfirmation) {
                $errors[] = 'Les deux nouveaux mots de passe ne correspondent pas.';
            }
        } elseif ($passwordConfirmation !== '') {
            $errors[] = 'Saisis le nouveau mot de passe avant sa confirmation.';
        }

        if ($errors !== []) {
            return ['user' => null, 'errors' => $errors];
        }

        $user->setPseudo($pseudo);
        $user->setEmail($email);

        if ($newPassword !== '') {
            $user->setPasswordHash(password_hash($newPassword, PASSWORD_DEFAULT));
        }

        $this->userManager->update($user);

        return ['user' => $user, 'errors' => []];
    }

    public function deleteUser(int $id): void
    {
        $this->userManager->delete($id);
    }

    /** @return string[] */
    private function validateIdentity(string $pseudo, string $email): array
    {
        $errors = [];
        $pseudoLength = function_exists('mb_strlen') ? mb_strlen($pseudo, 'UTF-8') : strlen($pseudo);

        if ($pseudoLength < 2 || $pseudoLength > 80) {
            $errors[] = 'Le pseudo doit contenir entre 2 et 80 caractères.';
        }

        if (strlen($email) > 190 || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            $errors[] = 'Saisis une adresse e-mail valide.';
        }

        return $errors;
    }

    private function formString(array $data, string $key): string
    {
        return isset($data[$key]) && is_string($data[$key]) ? $data[$key] : '';
    }

    private function passwordLength(string $password): int
    {
        return function_exists('mb_strlen') ? mb_strlen($password, 'UTF-8') : strlen($password);
    }
}
