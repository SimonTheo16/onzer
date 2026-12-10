<?php

class AlbumRepository extends Repository
{
    /**
     * Requête commune avec jointure.
     * On prend album.* et uniquement les colonnes nécessaires d'artist avec des alias,
     * pour éviter que artist.id n'écrase album.id.
     */
    private const SELECT = '
        SELECT 
            album.*,
            artist.name AS artist_name,
            artist.avatar_file AS artist_avatar_file
        FROM album
        JOIN artist ON album.artist_id = artist.id
    ';

    /**
     * Correspondances de la ligne PDO vers le constructeur d'Album :
     * - id          -> int $id            : Cast / conversion en entier.
     * - title       -> string $title      : Directement exploitable.
     * - year        -> int $year          : Cast / conversion en entier.
     * - artist_id   -> Artist $artist     : Instanciation d'un nouvel objet Artist via les colonnes jointes.
     * - cover_file  -> string $fileName   : Chaîne directe pour la pochette.
     * - tracks      -> array $tracks      : JSON décodé en tableau associatif avec json_decode(..., true).
     */
    private function hydrate(array $row): Album
    {
        $artist = new Artist(
            (int) $row['artist_id'],
            $row['artist_name'],$row['artist_avatar_file']
        );

        return new Album(
            (int) $row['id'],$row['title'],
            (int) $row['year'],
            $artist,$row['cover_file'],
            json_decode($row['tracks'], true)
        );
    }

    private function hydrateAll(array $rows): array
    {
        $albums = [];
        foreach ($rows as $row) {$albums[] = $this->hydrate($row);
        }
        return $albums;
    }

    /**
     * Récupère tous les albums triés par album.id croissant.
     *
     * @return Album[]
     */
    public function findAll(): array
    {
        $sql = self::SELECT . ' ORDER BY album.id ASC';$statement = $this->getPdo()->query($sql);
        $rows =$statement->fetchAll();

        return $this->hydrateAll($rows);
    }

    /**
     * Récupère un album par son identifiant.
     */
    public function findById(int $id): ?Album
    {
        $sql = self::SELECT . ' WHERE album.id = :id';$statement = $this->getPdo()->prepare($sql);
        $statement->execute([':id' =>$id]);

        $row =$statement->fetch();

        if ($row === false) {
            return null;
        }

        return $this->hydrate($row);
    }

    public function findByKeyword(string $keyword): array
    {
        $sql = self::SELECT
            . ' WHERE album.title ILIKE :title'
            . ' OR artist.name ILIKE :artist'
            . ' ORDER BY album.id';

        $stmt = self::getPdo()->prepare($sql);
        $stmt->execute([
            'title' => '%' . $keyword . '%',
            'artist' => '%' . $keyword . '%',
        ]);

        return $this->hydrateAll($stmt->fetchAll());
    }

    private function toParams(Album $album): array
    {
        return [
            'title'      => $album->getTitle(),
            'year'       => $album->getYear(),
            'artist_id'  => $album->getArtist()->getId(),
            'cover_file' => $album->getFileName(),
            'tracks'     => json_encode($album->getTracks(), JSON_UNESCAPED_UNICODE),
        ];
    }

    public function insert(Album $album): int
    {
        $sql = 'INSERT INTO album (title, year, artist_id, cover_file, tracks)
                VALUES (:title, :year, :artist_id, :cover_file, :tracks)
                RETURNING id';

        $statement = $this->getPdo()->prepare($sql);
        $statement->execute($this->toParams($album));

        return (int) $statement->fetchColumn();
    }

    public function update(Album $album): bool
    {
        $sql = 'UPDATE album
                SET title = :title,
                    year = :year,
                    artist_id = :artist_id,
                    cover_file = :cover_file,
                    tracks = :tracks
                WHERE id = :id';

        $params = $this->toParams($album);
        $params['id'] = $album->getId();

        $statement = $this->getPdo()->prepare($sql);
        $statement->execute($params);

        return $statement->rowCount() > 0;
    }

    public function deleteById(int $id): bool
    {
        $statement = $this->getPdo()->prepare('DELETE FROM album WHERE id = :id');
        $statement->execute(['id' => $id]);

        return $statement->rowCount() > 0;
    }

}