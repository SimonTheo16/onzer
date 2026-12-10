<?php
session_start();
require_once __DIR__ . '/core/functions.php';
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/core/Repository.php';
require_once __DIR__ . '/entities/User.php';
require_once __DIR__ . '/repositories/UserRepository.php';

if (currentUser() !== null) {
    redirect('list_albums.php');
}

$email = '';
$error = null;
$welcome = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    $user = (new UserRepository())->findByEmail($email);

    if ($user && password_verify($password, $user->getPasswordHash())) {
        $_SESSION['user'] = [
            'id' => $user->getId(),
            'first_name' => $user->getFirstName(),
            'last_name' => $user->getLastName(),
            'is_admin' => $user->isAdmin(),
        ];
        $destination = $_SESSION['redirect_after_login'] ?? 'list_albums.php';
        unset($_SESSION['redirect_after_login']);
        redirect($destination);
    } else {
        $error = "Identifiants incorrects.";
    }
}

render('login', [
    'pageTitle' => 'Connexion — Onzer',
    'authLayout' => false,
    'email' => $email,
    'error' => $error,
    'welcome' => $welcome
]);

?>