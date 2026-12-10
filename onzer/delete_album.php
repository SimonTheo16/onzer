<?php
session_start();
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/core/Repository.php';
require_once __DIR__ . '/entities/Artist.php';
require_once __DIR__ . '/entities/Album.php';
require_once __DIR__ . '/repositories/ArtistRepository.php';
require_once __DIR__ . '/repositories/AlbumRepository.php';
require_once __DIR__ . '/core/functions.php';
require_once __DIR__ . '/entities/User.php';
require_once __DIR__ . '/repositories/UserRepository.php';
requireAdmin();

$id = (int) ($_GET['id'] ?? 0);
$albumRepository = new AlbumRepository();
$album = $albumRepository->findById($id);

if ($album === null) {
    http_response_code(404);
    render('404', ['pageTitle' => 'Album introuvable — Onzer']);
    exit;
}

 $error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = $_POST['password'] ?? '';
    $user = (new UserRepository())->findById((int) currentUser()['id']);
    if ($user === null || !password_verify($password, $user->getPasswordHash())) {
        $error = 'Mot de passe incorrect.';
    } else {
        $albumRepository->deleteById($album->getId());
        setFlash('Album supprimé.');
        redirect('list_albums.php');
    }
}

render('delete_album', [
    'pageTitle' => "Supprimer l'album — Onzer",
    'album' => $album,
    'error' => $error,
]);