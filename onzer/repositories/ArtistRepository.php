<?php

class ArtistRepository extends Repository
{
    private function hydrate(array $row): Artist
    {
        return new Artist(
            (int) $row['id'],
            $row['name'],
            $row['avatar_file']
        );
    }

    private function hydrateAll(array $rows): array
    {
        $artists = [];
        foreach ($rows as $row) {
            $artists[] = $this->hydrate($row);
        }
        return $artists;
    }
    public function insert(Artist $artist): int
    {
        $sql = 'INSERT INTO artist (name, avatar_file) VALUES (:name, :avatar_file) RETURNING id';
        $statement = $this->getPdo()->prepare($sql);
        $statement->execute([
            'name' => $artist->getName(),
            'avatar_file' => $artist->getAvatarFile(),
        ]);

        return (int) $statement->fetchColumn();
    }

    /**
     * Récupère tous les artistes triés par id croissant.
     *
     * @return Artist[]
     */
    public function findAll(): array
    {
        $sql = 'SELECT * FROM artist ORDER BY id ASC';
        // Utilisation de getPdo() fourni par la classe Repository
        $statement = $this->getPdo()->query($sql);
        $rows = $statement->fetchAll();

        return $this->hydrateAll($rows);
    }

    public function findById(int $id): ?Artist
    {
        $sql = 'SELECT * FROM artist WHERE id = :id';
        // Utilisation de getPdo() fourni par la classe Repository
        $statement = $this->getPdo()->prepare($sql);
        $statement->execute([':id' => $id]);

        $row = $statement->fetch();

        if ($row === false) {
            return null;
        }

        return $this->hydrate($row);
    }

    public function findOneByName(string $name): ?Artist
    {
        $stmt = self::getPdo()->prepare('SELECT * FROM artist WHERE LOWER(name) = LOWER(:name)');
        $stmt->execute(['name' => $name]);
        $row = $stmt->fetch();

        return $row === false ? null : $this->hydrate($row);
    }
    
}

?>