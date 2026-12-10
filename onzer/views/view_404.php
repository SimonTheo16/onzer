<?php $pageTitle = '404 — Onzer'; require __DIR__ . '/header.php'; ?>

<section class="onzer-panel d-flex align-items-center justify-content-center text-center p-5" style="min-height:75vh">
  <div>
    <div class="error-code">404</div>
    <h1 class="display-6 fw-bold mt-4">Oups ! Page introuvable</h1>
    <p class="onzer-muted mb-4">La page que vous recherchez n'existe pas ou a été déplacée.</p>
    <a href="list_albums.php" class="btn btn-onzer btn-lg"><i class="fa-solid fa-house"></i> &nbsp; Retour au catalogue</a>
  </div>
</section>

<?php require __DIR__ . '/footer.php'; ?>
