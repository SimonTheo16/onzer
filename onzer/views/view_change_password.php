<?php require __DIR__ . '/header.php'; ?>

<section class="onzer-card auth-box">
  <h1 class="h2 fw-bold mb-4">Changer le mot de passe</h1>
  <?php if (!empty($error)): ?>
    <p class="alert alert-danger" role="alert"><?= htmlspecialchars($error) ?></p>
  <?php endif; ?>
  <form method="post" action="change_password.php">
    <div class="mb-3">
      <label for="current_password" class="form-label">Mot de passe actuel</label>
      <input type="password" class="form-control" id="current_password" name="current_password" required>
    </div>
    <div class="mb-3">
      <label for="new_password" class="form-label">Nouveau mot de passe</label>
      <input type="password" class="form-control" id="new_password" name="new_password" required>
    </div>
    <div class="mb-3">
      <label for="new_password_confirmation" class="form-label">Confirmer le nouveau mot de passe</label>
      <input type="password" class="form-control" id="new_password_confirmation" name="new_password_confirmation" required>
    </div>
    <button type="submit" class="btn btn-onzer w-100">Modifier le mot de passe</button>
  </form>
</section>

<?php require __DIR__ . '/footer.php'; ?>
