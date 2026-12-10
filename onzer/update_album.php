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

$id = (int) ($_GET['id'] ?? 0);
$albumRepository = new AlbumRepository();
$album = $albumRepository->findById($id);

if ($album === null) {
    http_response_code(404);
    render('404', ['pageTitle' => 'Album introuvable — Onzer']);
    exit;
}

$artistRepository = new ArtistRepository();
$artists = $artistRepository->findAll();
$errors = [];

$tracks = $album->getTracks();
while (count($tracks) < 5) {
    $tracks[] = ['title' => '', 'duration' => ''];
}

$form = [
    'title' => $album->getTitle(),
    'year' => (string) $album->getYear(),
    'artist_id' => (string) $album->getArtist()->getId(),
    'tracks' => $tracks,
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
            ? $album->getFileName()
            : saveCover($coverFile);

        $updatedAlbum = albumFromForm($album->getId(), $form, $artists, $fileName);

        if (!$albumRepository->update($updatedAlbum)) {
            http_response_code(404);
            render('404', ['pageTitle' => 'Album introuvable — Onzer']);
            exit;
        }

        setFlash('Album modifié.');
        redirect('play_track.php?album_id=' . $album->getId() . '&track=0');
    }
}

render('album_form', [
    'pageTitle' => 'Modifier l\'album — Onzer',
    'artists' => $artists,
    'form' => $form,
    'error' => $errors,
    'errors' => $errors,
]);