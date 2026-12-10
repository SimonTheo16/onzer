<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($pageTitle ?? 'Onzer') ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" rel="stylesheet">
  <link href="css/onzer.css" rel="stylesheet">
</head>
<body>
<?php if ($authLayout ?? true): ?>
<header class="onzer-header">
  <a href="list_albums.php" class="onzer-logo"><span>ϑ</span> Onzer</a>
  <?php $headerUser = currentUser(); ?>
  <?php if ($headerUser !== null && $headerUser['is_admin']): ?>
    <a class="nav-link" href="create_album.php"><i class="fa-solid fa-compact-disc"></i> &nbsp; Ajouter un album</a>
    <a class="nav-link" href="create_artist.php"><i class="fa-solid fa-microphone"></i> &nbsp; Ajouter un artiste</a>
  <?php endif; ?>
  <?php if ($headerUser === null): ?>
    <a class="nav-link" href="login.php"><i class="fa-solid fa-arrow-right-to-bracket"></i> &nbsp; Connexion</a>
    <a class="nav-link" href="create_user.php"><i class="fa-solid fa-user-plus"></i> &nbsp; Inscription</a>
  <?php else: ?>
    <span class="nav-link"><?= htmlspecialchars($headerUser['first_name'] . ' ' . $headerUser['last_name']) ?></span>
    <a class="nav-link" href="change_password.php"><i class="fa-solid fa-key"></i> &nbsp; Mot de passe</a>
    <a class="nav-link" href="logout.php"><i class="fa-solid fa-arrow-right-from-bracket"></i> &nbsp; Déconnexion</a>
  <?php endif; ?>
  <nav class="onzer-nav" aria-label="Navigation principale">
    <a class="nav-link" href="list_albums.php"><i class="fa-solid fa-house" aria-hidden="true"></i> &nbsp; Catalogue</a>
  </nav>
</header>
<?php endif; ?>
<main class="<?= ($authLayout ?? true) ? 'onzer-main' : (!empty($homeLayout) ? 'auth-page home-page' : 'auth-page') ?>">

<?php $flash = takeFlash(); ?>
<?php if ($flash !== null): ?>
  <div class="alert alert-success alert-dismissible fade show" role="alert">
    <?= htmlspecialchars($flash) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
  </div>
<?php endif; ?>
