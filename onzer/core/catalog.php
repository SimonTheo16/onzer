<?php

require_once __DIR__ . '/../entities/Artist.php';
require_once __DIR__ . '/../entities/Album.php';

function getAllArtists(): array
{
    static $artists = null;

    if ($artists === null) {
        $artists = [
            1 => new Artist(1, 'SSH', 'ssh.png'),
            2 => new Artist(2, 'Maitre Git', 'maitre-git.png'),
            3 => new Artist(3, 'Katy Query', 'katy-query.png'),
            4 => new Artist(4, 'Loopal', 'loopal.png'),
        ];
    }

    return $artists;
}

function getAllAlbums(): array
{
    static $albums = null;

    if ($albums === null) {
        $artists = getAllArtists();

        $albums = [
            new Album(1, 'Rootkit', 2019, $artists[1], 'rootkit-ssh.png', [
                ['title' => 'Champs chiffrés', 'duration' => '03:42'],
                ['title' => 'Auto.exe', 'duration' => '02:58'],
                ['title' => 'MySQL Day', 'duration' => '04:11'],
                ['title' => 'Go More RAM', 'duration' => '03:27'],
            ]),
            new Album(2, 'Couche 7', 2015, $artists[1], 'couche-7-ssh.png', [
                ['title' => 'AES-7', 'duration' => '03:35'],
                ['title' => 'Fichier', 'duration' => '03:51'],
                ['title' => 'Allô, modem', 'duration' => '04:06'],
                ['title' => 'Inter-loop', 'duration' => '02:49'],
            ]),
            new Album(3, "J'me push", 2013, $artists[2], 'j-me-push-maitre-git.png', [
                ['title' => 'Sappés comme Java', 'duration' => '03:18'],
                ['title' => 'Est-ce que tu merges ?', 'duration' => '03:46'],
                ['title' => 'Zom-bit', 'duration' => '04:02'],
                ['title' => 'Build brisé', 'duration' => '02:57'],
            ]),
            new Album(4, 'Beta', 2013, $artists[2], 'beta-maitre-git.png', [
                ['title' => 'Tout commit', 'duration' => '03:29'],
                ['title' => 'Laissez compiler', 'duration' => '03:54'],
                ['title' => 'Warnings Style', 'duration' => '02:44'],
                ['title' => 'Tu vas me linker', 'duration' => '04:15'],
            ]),
            new Album(5, 'I Queried a View', 2008, $artists[3], 'i-queried-a-view-katy-query.png', [
                ['title' => 'Hot N Code', 'duration' => '03:37'],
                ['title' => 'Linking of You', 'duration' => '04:01'],
                ['title' => 'Waking Up in Vagrant', 'duration' => '03:22'],
                ['title' => 'URL So Grey', 'duration' => '03:48'],
            ]),
            new Album(6, 'Trop bool', 2018, $artists[4], 'trop-bool-loopal.png', [
                ['title' => '1000 CSS', 'duration' => '03:16'],
                ['title' => 'UI Design', 'duration' => '03:43'],
                ['title' => 'Beau l’algo', 'duration' => '03:58'],
                ['title' => 'DOMs', 'duration' => '02:51'],
            ]),
        ];

        foreach ($albums as $album) {
            $album->getArtist()->ajouterAlbum($album);
        }
    }

    return $albums;
}

function getAlbumById(int $id): ?Album
{
    foreach (getAllAlbums() as $album) {
        if ($album->getId() === $id) {
            return $album;
        }
    }

    return null;
}
