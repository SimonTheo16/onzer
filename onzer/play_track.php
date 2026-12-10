<?php
session_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/core/Repository.php';
require_once __DIR__ . '/entities/Artist.php';
require_once __DIR__ . '/entities/Album.php';
require_once __DIR__ . '/repositories/ArtistRepository.php';
require_once __DIR__ . '/repositories/AlbumRepository.php';
require_once __DIR__ . '/core/functions.php';

$albumId = filter_input(INPUT_GET, 'album_id', FILTER_VALIDATE_INT);
$trackIndex = filter_input(INPUT_GET, 'track', FILTER_VALIDATE_INT);

$albumRepo = new AlbumRepository();
$album = $albumId !== null && $albumId !== false ? $albumRepo->findById($albumId) : null;

// Vérification de l'album et de la piste (la gestion 404 reste intacte)
if ($album === null || $trackIndex === null || $trackIndex === false || !isset($album->getTracks()[$trackIndex])) {
    http_response_code(404);
    render('404', ['pageTitle' => 'Page non trouvée - Onzer']);
    exit;
}

$artistRepo = new ArtistRepository();
$artists    = $artistRepo->findAll();

$track = $album->getTracks()[$trackIndex];

render('player', [
    'pageTitle'    => $album->getTitle() . ' - Onzer',
    'album'        => $album,
    'currentTrack' => $trackIndex,
    'trackIndex'   => $trackIndex,
    'track'        => $track,
    'artists'      => $artists,
]);

?>