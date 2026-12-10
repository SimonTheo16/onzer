<footer class="onzer-player">
  <div class="onzer-player-progress-row">
    <div class="onzer-player-progress">
      <div class="onzer-player-progress-value"></div>
    </div>
    <span class="onzer-player-current-time">0:00</span>
    <span class="onzer-player-duration">03:54</span>
  </div>
  <div class="onzer-player-content">
    <div class="onzer-player-track">
      <a href="list_albums.php" class="onzer-player-cover">
        <img class="album-cover" src="images/pochettes/beta-maitre-git.png" alt="">
      </a>
      <div class="onzer-player-info">
        <span class="onzer-player-title">Laissez compiler</span>
        <span class="onzer-player-artist">Maitre Git</span>
      </div>
      <button type="button" class="onzer-player-like" disabled aria-label="Ajouter aux favoris"><i class="fa-regular fa-heart"></i></button>
    </div>

    <div class="onzer-player-controls">
      <div class="onzer-player-buttons">
        <button type="button" class="onzer-control" disabled aria-label="Lecture aléatoire"><i class="fa-solid fa-shuffle" aria-hidden="true"></i></button>
        <button type="button" class="onzer-control" disabled aria-label="Morceau précédent"><i class="fa-solid fa-backward-step" aria-hidden="true"></i></button>
        <button type="button" class="onzer-control onzer-play" disabled aria-label="Lecture"><i class="fa-solid fa-play"></i></button>
        <button type="button" class="onzer-control" disabled aria-label="Morceau suivant"><i class="fa-solid fa-forward-step" aria-hidden="true"></i></button>
        <button type="button" class="onzer-control" disabled aria-label="Répéter"><i class="fa-solid fa-repeat" aria-hidden="true"></i></button>
      </div>
    </div>

    <div class="onzer-player-actions">
      <button type="button" class="onzer-control" disabled aria-label="Afficher la liste"><i class="fa-solid fa-list" aria-hidden="true"></i></button>
      <span class="onzer-volume-icon"><i class="fa-solid fa-volume-high"></i></span>
      <input type="range" class="onzer-volume" disabled aria-label="Volume" min="0" max="100" value="75">
    </div>
  </div>
</footer>
