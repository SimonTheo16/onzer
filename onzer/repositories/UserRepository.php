<?php

class UserRepository extends Repository
{
    private function hydrate(array $row): User
    {
        $isAdmin = $row['is_admin'] === true
            || $row['is_admin'] === 't'
            || $row['is_admin'] === 1
            || $row['is_admin'] === '1';

        return new User(
            (int) $row['id'],
            $row['first_name'],
            $row['last_name'],
            $row['email'],
            $row['password_hash'],
            $isAdmin
        );
    }

    private function toParams(User $user): array
    {
        return [
            'first_name' => $user->getFirstName(),
            'last_name' => $user->getLastName(),
            'email' => $user->getEmail(),
            'password_hash' => $user->getPasswordHash(),
            'is_admin' => (int) $user->isAdmin(),
        ];
    }

    public function findByEmail(string $email): ?User
    {
        $statement = $this->getPdo()->prepare('SELECT * FROM users WHERE email = :email');
        $statement->execute(['email' => $email]);
        $row = $statement->fetch();
        return $row === false ? null : $this->hydrate($row);
    }

    public function findById(int $id): ?User
    {
        $statement = $this->getPdo()->prepare('SELECT * FROM users WHERE id = :id');
        $statement->execute(['id' => $id]);
        $row = $statement->fetch();
        return $row === false ? null : $this->hydrate($row);
    }

    public function insert(User $user): int
    {
        $sql = 'INSERT INTO users (first_name, last_name, email, password_hash, is_admin)
                VALUES (:first_name, :last_name, :email, :password_hash, :is_admin)
                RETURNING id';
        $statement = $this->getPdo()->prepare($sql);
        $statement->execute($this->toParams($user));
        return (int) $statement->fetchColumn();
    }

    public function updatePassword(int $id, string $passwordHash): void
    {
        $statement = $this->getPdo()->prepare(
            'UPDATE users SET password_hash = :password_hash WHERE id = :id'
        );
        $statement->execute([
            'password_hash' => $passwordHash,
            'id' => $id,
        ]);
    }
}
