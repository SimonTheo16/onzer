<?php
session_start();
require_once __DIR__ . '/core/functions.php';
if (currentUser() !== null) {
    redirect('list_albums.php');
}
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/core/Repository.php';
require_once __DIR__ . '/entities/User.php';
require_once __DIR__ . '/repositories/UserRepository.php';

$firstName = '';
$lastName = '';
$email = '';
$error = null;
$success = null;
$userRepository = new UserRepository();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstName = trim($_POST['firstName'] ?? '');
    $lastName = trim($_POST['lastName'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm'] ?? '';

    if ($firstName === '' || $lastName === '') {
        $error = "Saisissez votre prénom et votre nom.";
    } elseif (mb_strlen($firstName) > 100 || mb_strlen($lastName) > 100) {
        $error = "Le prénom et le nom ne peuvent pas dépasser 100 caractères.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Saisissez une adresse email valide.";
    } elseif (mb_strlen($password) < 8) {
        $error = "Le mot de passe doit contenir au moins 8 caractères.";
    } elseif ($password !== $confirm) {
        $error = "Les deux mots de passe ne correspondent pas.";
    } elseif ($userRepository->findByEmail($email) !== null) {
        $error = "Cette adresse email est déjà utilisée.";
    } else {
        $userRepository->insert(new User(
            null,
            $firstName,
            $lastName,
            $email,
            password_hash($password, PASSWORD_DEFAULT),
            false
        ));
        setFlash("Compte créé pour {$firstName} {$lastName}.");
        redirect('login.php');
    }
}

render('create_user', [
    'pageTitle' => 'Inscription — Onzer',
    'authLayout' => false,
    'firstName' => $firstName,
    'lastName' => $lastName,
    'email' => $email,
    'error' => $error,
    'success' => $success
]);

?>