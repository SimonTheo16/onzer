<?php

const POCHETTES_BASE_URL = 'images/pochettes/';

function render(string $view, array $data = []): void
{
    extract($data);
    require __DIR__ . '/../views/view_' . $view . '.php';
}

function redirect(string $url): never
{
    header('Location: ' . $url);
    exit;
}

function currentUser(): ?array
{
    return $_SESSION['user'] ?? null;
}

function requireAdmin(): void
{
    $user = currentUser();
    if ($user === null || !$user['is_admin']) {
        $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'] ?? 'list_albums.php';
        redirect('login.php');
    }
}

function requireLogin(): void
{
    if (currentUser() === null) {
        $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'] ?? 'list_albums.php';
        redirect('login.php');
    }
}

function setFlash(string $message): void
{
    $_SESSION['flash'] = $message;
}

function takeFlash(): ?string
{
    $message = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $message;
}

?>
