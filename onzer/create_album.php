<?php
session_start();
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/core/Repository.php';
require_once __DIR__ . '/entities/Artist.php';
require_once __DIR__ . '/entities/Album.php';
require_once __DIR__ . '/repositories/ArtistRepository.php';
require_once __DIR__ . '/repositories/AlbumRepository.php';
require_once __DIR__ . '/core/functions.php';
require_once __DIR__ . '/core/validation.php';
require_once __DIR__ . '/core/upload.php';
requireAdmin();

$artistRepository = new ArtistRepository();
$albumRepository = new AlbumRepository();
$artists = $artistRepository->findAll();
$errors = [];

$form = [
    'title' => '',
    'year' => '',
    'artist_id' => '',
    'tracks' => array_fill(0, 5, ['title' => '', 'duration' => '']),
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $form['title'] = $_POST['title'] ?? '';
    $form['year'] = $_POST['year'] ?? '';
    $form['artist_id'] = $_POST['artist_id'] ?? '';

    $form['tracks'] = [];
    $postedTracks = $_POST['track'] ?? [];
    $postedDurations = $_POST['duration'] ?? [];

    $max = max(5, count($postedTracks));
    for ($i = 0; $i < $max; $i++) {
        $form['tracks'][] = [
            'title' => $postedTracks[$i] ?? '',
            'duration' => $postedDurations[$i] ?? '',
        ];
    }

    $errors = validateAlbum($form, $artists) ?? [];

    $coverFile = $_FILES['cover'] ?? ['error' => UPLOAD_ERR_NO_FILE];
    $coverError = validateCover($coverFile);
    if ($coverError !== null) {
        $errors['cover'] = $coverError;
    }

    if (empty($errors)) {
        $fileName = ($coverFile['error'] === UPLOAD_ERR_NO_FILE)
            ? 'sans-pochette.svg'
            : saveCover($coverFile);

        $album = albumFromForm(null, $form, $artists, $fileName);
        $albumId = $albumRepository->insert($album);
        setFlash('Album ajouté.');
        redirect('play_track.php?album_id=' . $albumId . '&track=0');
    }
}

render('album_form', [
    'pageTitle' => 'Nouvel album — Onzer',
    'artists' => $artists,
    'form' => $form,
    'error' => $errors,
    'errors' => $errors,
]);