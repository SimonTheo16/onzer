<?php require __DIR__ . '/header.php'; ?>

<section class="onzer-panel p-4 p-lg-5" style="max-width:760px">
  <div class="text-uppercase small fw-bold onzer-muted">Administration</div>
  <h1 class="display-6 onzer-title mb-3">Supprimer l'album</h1>
  <p class="mb-4">
    L'album « <?= htmlspecialchars($album->getTitle()) ?> » de <?= htmlspecialchars($album->getArtist()->getName()) ?>
    et ses <?= count($album->getTracks()) ?> morceaux seront supprimés définitivement.
  </p>

  <?php if (!empty($error)): ?>
    <p class="alert alert-danger" role="alert"><?= htmlspecialchars($error) ?></p>
  <?php endif; ?>
  <form method="post" action="delete_album.php?id=<?= $album->getId() ?>">
    <div class="mb-4">
      <label for="password" class="form-label">Mot de passe</label>
      <input type="password" class="form-control" id="password" name="password" required>
    </div>
    <div class="d-flex gap-2">
      <button type="submit" class="btn btn-danger">Supprimer</button>
      <a href="list_albums.php" class="btn btn-outline-secondary">Annuler</a>
    </div>
  </form>
</section>

<?php require __DIR__ . '/footer.php'; ?>
