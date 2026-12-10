<?php require __DIR__ . '/header.php'; ?>
<section class="auth-login-shell">
  <a href="index.php" class="onzer-logo auth-brand"><span>ϑ</span> Onzer</a>
  <div class="onzer-card auth-box">
    <div class="auth-form-heading mb-4">
      <div class="text-uppercase small fw-bold onzer-muted">Heureux de te revoir</div>
      <h1 class="h1 fw-bold mt-2 mb-2">Identifie-toi</h1>
      <p class="onzer-muted mb-0">Connecte-toi pour retrouver ton univers musical.</p>
    </div>
    <?php if (!empty($error)): ?>
      <p class="alert alert-danger" role="alert"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>
    <?php if (!empty($welcome)): ?>
      <p class="alert alert-success" role="alert"><?= htmlspecialchars($welcome) ?></p>
    <?php endif; ?>

<form action="login.php" method="post">
  <div class="mb-3">
    <label for="email" class="form-label">Adresse email</label>
    <input type="email" class="form-control form-control-lg" id="email" name="email" value="<?= htmlspecialchars($email) ?>">
  </div>
  <div class="mb-3">
    <label for="password" class="form-label">Mot de passe</label>
    <input type="password" class="form-control form-control-lg" id="password" name="password">
  </div>
  <button type="submit" class="btn btn-onzer btn-lg w-100">Se connecter</button>
</form>
    <p class="text-center onzer-muted mt-4 mb-0">Nouveau sur Onzer ? <a href="create_user.php" class="auth-link">Créer un compte</a></p>
  </div>
</section>
<?php require __DIR__ . '/footer.php'; ?>
