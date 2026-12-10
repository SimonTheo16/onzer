<?php require_once __DIR__ . '/header.php'; ?>

<div class="mb-4">
  <a href="list_albums.php" class="onzer-muted"><i class="fa-solid fa-chevron-left" aria-hidden="true"></i> Retour au catalogue</a>
</div>
<section class="player-page">
  <div class="player-container">
    <div class="album-heading mb-4">
      <h1 class="album-heading-title mb-2"><?= htmlspecialchars($album->getTitle()) ?></h1>
      <div class="album-heading-meta">
        <strong><?= htmlspecialchars($album->getArtist()->getName()) ?></strong><span aria-hidden="true">•</span>
        <span><?= htmlspecialchars($album->getYear()) ?></span><span aria-hidden="true">•</span><span><?= htmlspecialchars(count($album->getTracks())) ?> morceaux</span>
      </div>
    </div>
    <div class="row align-items-start g-5 player-layout">
      <div class="col-lg-5 text-center">
        <div class="player-cover">
          <img class="album-cover" src="<?= htmlspecialchars($album->getCoverUrl()) ?>" alt="Pochette de <?= htmlspecialchars($album->getTitle()) ?>">
        </div>
      </div>
      <div class="col-lg-7">
        <div class="player-tracklist player-tracklist-column">
          <div class="p-3 border-bottom"><h2 class="h6 mb-0 fw-bold">Morceaux de l'album</h2></div>
          <!-- Modèle à répéter avec foreach ; la deuxième ligne est active. -->
          <?php foreach ($album->getTracks() as $index => $t): ?>
          <a href="play_track.php?album_id=<?= $album->getId() ?>&track=<?= $index ?>" class="player-track<?= ($index === $currentTrack) ? ' active' : '' ?>">
            <span class="player-track-number"><?= htmlspecialchars($index + 1) ?></span>
            <span class="player-track-name"><?= htmlspecialchars($t['title']) ?></span>
            <span class="player-track-duration"><?= htmlspecialchars($t['duration'])?></span>
            <span class="track-play-button"><i class="fa-solid fa-play" aria-hidden="true"></i> Play</span>
          </a>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</section>
<div style="height:100px"></div>

<?php require_once __DIR__ . '/player_footer.php'; ?>
