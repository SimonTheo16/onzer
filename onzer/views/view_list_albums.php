<?php require __DIR__ . '/header.php'; ?>

<div class="catalog-heading mb-5">
  <div>
    <div class="text-uppercase small fw-bold onzer-muted">Bienvenue sur</div>
    <h1 class="display-5 onzer-title mb-1">Catalogue des albums</h1>
    <p class="onzer-muted mb-0">Explore les albums de ton catalogue musical.</p>
  </div>
  <form action="list_albums.php" method="get" class="search-bar">
      <input type="search" name="q" placeholder="Artiste, album…" value="<?= htmlspecialchars($q ?? '') ?>">
      <button type="submit">Rechercher</button>
  </form>
</div>

<section class="mb-5" aria-labelledby="artists-title">
  <h2 id="artists-title" class="h5 fw-bold mb-3">Artistes</h2>
  <div class="artist-avatars">
    <!-- Modèle à répéter pour chaque artiste. -->
    <?php foreach ($artists as $artist): ?>
    <div class="artist-avatar-item">
      <img class="artist-avatar" src="<?= htmlspecialchars($artist->getAvatarURL()) ?>" alt="Portrait de <?= htmlspecialchars($artist->getName())?>">
      <span><?= htmlspecialchars($artist->getName())?></span>
    </div>
    <?php endforeach; ?>
  </div>
</section>

<div class="row g-4">
  <!-- Modèle à répéter pour chaque album. -->
  <?php foreach ($albums as $album): ?>
  <div class="col-6 col-md-4 col-xl-3">
    <article class="onzer-card album-card">
      <a href="play_track.php?album_id=<?= $album->getId() ?>&track=0" class="d-block">
        <img class="album-cover" src="<?= htmlspecialchars($album->getCoverURL()) ?>" alt="Pochette de <?= htmlspecialchars($album->getTitle())?>">
      </a>
      <div class="album-info d-flex align-items-end gap-2">
        <a href="play_track.php?album_id=<?= $album->getId() ?>&track=0" class="flex-grow-1 min-width-0">
          <?php $catalogUser = currentUser(); ?>
          <?php if ($catalogUser !== null && $catalogUser['is_admin']): ?>
            <a href="update_album.php?id=<?= $album->getId() ?>" class="btn btn-sm btn-outline-secondary">Modifier</a>
            <a href="delete_album.php?id=<?= $album->getId() ?>" class="btn btn-sm btn-outline-danger">Supprimer</a>
          <?php endif; ?>
          <div class="album-title"><?= htmlspecialchars($album->getTitle())?></div>
          <div class="onzer-muted"><?= htmlspecialchars($album->getYear() ) ?></div>
        </a>
        <a href="play_track.php?album_id=<?= $album->getId() ?>&track=0" class="album-play-button" aria-label="Lire l'album <?= htmlspecialchars($album->getTitle())?>" title="Lire l'album">
          <i class="fa-solid fa-play" aria-hidden="true"></i><span>Lire</span>
        </a>
      </div>
    </article>
  </div>
  <?php endforeach; ?>
</div>

<?php require __DIR__ . '/footer.php'; ?>


