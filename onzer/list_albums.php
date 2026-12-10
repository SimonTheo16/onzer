<?php
session_start();
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/core/Repository.php';
require_once __DIR__ . '/entities/Artist.php';
require_once __DIR__ . '/entities/Album.php';
require_once __DIR__ . '/repositories/ArtistRepository.php';
require_once __DIR__ . '/repositories/AlbumRepository.php';
require_once __DIR__ . '/core/functions.php';

$q = trim($_GET['q'] ?? '');

$artistRepository = new ArtistRepository();
$albumRepository = new AlbumRepository();

$artists = $artistRepository->findAll();
$albums = $q === ''
    ? $albumRepository->findAll()
    : $albumRepository->findByKeyword($q);

render('list_albums', [
    'pageTitle' => 'Catalogue',
    'artists' => $artists,
    'albums' => $albums,
    'q' => $q,
]);

?>