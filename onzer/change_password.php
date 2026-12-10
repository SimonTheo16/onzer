<?php

session_start();
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/core/Repository.php';
require_once __DIR__ . '/entities/User.php';
require_once __DIR__ . '/repositories/UserRepository.php';
require_once __DIR__ . '/core/functions.php';

requireLogin();

$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $currentPassword = $_POST['current_password'] ?? '';
    $newPassword = $_POST['new_password'] ?? '';
    $confirmation = $_POST['new_password_confirmation'] ?? '';

    $user = (new UserRepository())->findById((int) currentUser()['id']);

    if ($user === null || !password_verify($currentPassword, $user->getPasswordHash())) {
        $error = 'Mot de passe actuel incorrect.';
    } elseif ($newPassword !== $confirmation) {
        $error = 'Les deux mots de passe ne correspondent pas.';
    } else {
        $hash = password_hash($newPassword, PASSWORD_DEFAULT);
        (new UserRepository())->updatePassword($user->getId(), $hash);
        setFlash('Mot de passe modifié.');
        redirect('list_albums.php');
    }
}

render('change_password', [
    'pageTitle' => 'Changer le mot de passe',
    'error' => $error,
]);
