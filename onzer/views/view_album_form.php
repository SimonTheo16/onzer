<?php require __DIR__ . '/header.php'; ?>

<div class="mb-4">
  <div class="text-uppercase small fw-bold onzer-muted">Administration</div>
  <h1 class="display-6 onzer-title"><?= !empty($album) ? "Modifier l'album" : 'Ajouter un album' ?></h1>
</div>
<section class="onzer-panel p-4 p-lg-5">
  <?php if (!empty($error)): ?>
    <p class="alert alert-danger" role="alert"><?= htmlspecialchars($error) ?></p>
  <?php endif; ?>
  <?php if (!empty($success)): ?>
    <p class="alert alert-success" role="alert"><?= htmlspecialchars($success) ?></p>
  <?php endif; ?>

  <form action="" method="post" enctype="multipart/form-data">
    <div class="mb-3">
      <label for="title" class="form-label">Titre de l'album</label>
      <input type="text" class="form-control" id="title" name="title" value="<?= htmlspecialchars($form['title']) ?>">
    </div>
    <div class="mb-3">
      <label for="year" class="form-label">Année</label>
      <input type="number" class="form-control" id="year" name="year" value="<?= htmlspecialchars($form['year']) ?>">
    </div>
    <div class="mb-3">
      <label for="artist_id" class="form-label">Artiste</label>
      <select class="form-select" id="artist_id" name="artist_id">
        <option value="">Choisissez un artiste</option>
        <?php foreach ($artists as $artist): ?>
          <option value="<?= htmlspecialchars($artist->getId()) ?>" <?= (string)$form['artist_id'] === (string)$artist->getId() ? 'selected' : '' ?>>
            <?= htmlspecialchars($artist->getName()) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="mb-3">
      <label for="cover" class="form-label">Pochette (facultative)</label>
      <input type="file" class="form-control" id="cover" name="cover" accept="image/jpeg,image/png,image/webp">
      <?php if (!empty($errors['cover'])): ?>
        <div class="invalid-feedback d-block"><?= htmlspecialchars($errors['cover']) ?></div>
      <?php endif; ?>
    </div>
    <div class="mb-3">
      <label class="form-label">Morceaux</label>
      <?php foreach ($form['tracks'] as $index => $track): ?>
        <div class="input-group mb-2">
          <input type="text" class="form-control" name="track[]" placeholder="Titre du morceau" value="<?= htmlspecialchars($track['title']) ?>">
          <input type="text" class="form-control" name="duration[]" placeholder="mm:ss" value="<?= htmlspecialchars($track['duration']) ?>">
        </div>
      <?php endforeach; ?>
    </div>
    <button type="submit" class="btn btn-onzer">Enregistrer</button>
    <a href="list_albums.php" class="btn btn-outline-secondary">Annuler</a>
  </form>
</section>

<?php require __DIR__ . '/footer.php'; ?>