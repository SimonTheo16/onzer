<?php
session_start();
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/core/Repository.php';
require_once __DIR__ . '/entities/Artist.php';
require_once __DIR__ . '/entities/Album.php';
require_once __DIR__ . '/repositories/ArtistRepository.php';
require_once __DIR__ . '/core/functions.php';
requireAdmin();

$name = '';
$errors = [];
$success = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $artistRepository = new ArtistRepository();

    if ($name === '') {
        $errors['name'] = 'Entrez un nom.';
    } elseif (mb_strlen($name) > 50) 
        {
            $errors['name'] = '50 caractères maximum.';
        } elseif ($artistRepository->findOneByName($name) !== null) 
            {
                $errors['name'] = 'Cet artiste existe déjà.';
            }

    if (empty($errors)) 
    {
        $artistRepository->insert(new Artist(null, $name));
        setFlash('Artiste ajouté.');
        redirect('list_albums.php');
        $name = '';
    }
}

render('artist_form', [
    'pageTitle' => 'Ajouter un artiste',
    'name' => $name,
    'errors' => $errors,
]);

?>