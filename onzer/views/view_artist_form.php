<?php require __DIR__ . '/header.php'; ?>

<section class="onzer-panel p-4 p-lg-5" style="max-width:760px">
  <div class="text-uppercase small fw-bold onzer-muted">Administration</div>
  <h1 class="display-6 onzer-title mb-4">Nouvel artiste</h1>
  <?php if (!empty($error)): ?>
    <p class="alert alert-danger" role="alert"><?= htmlspecialchars($error) ?></p>
  <?php endif; ?>
  <?php if (!empty($success)): ?>
    <p class="alert alert-success" role="alert"><?= htmlspecialchars($success) ?></p>
  <?php endif; ?>

<form action="create_artist.php" method="post">
  <div class="mb-3">
    <label for="name" class="form-label">Nom de l'artiste</label>
    <input type="text" class="form-control form-control-lg" id="name" name="name" value="<?= htmlspecialchars($name) ?>">
  </div>
  <button type="submit" class="btn btn-onzer">Enregistrer</button>
  <a href="list_albums.php" class="btn btn-outline-secondary">Annuler</a>
</form>
</section>

<?php require __DIR__ . '/footer.php'; ?>
