<?php require __DIR__ . '/header.php'; ?>
<section class="onzer-card auth-box">
  <div class="text-center mb-4">
    <a href="index.php" class="onzer-logo d-inline-block m-0"><span>ϑ</span> Onzer</a>
    <h1 class="h2 fw-bold mt-4">Inscription</h1>
  </div>
  <?php if (!empty($error)): ?>
    <p class="alert alert-danger" role="alert"><?= htmlspecialchars($error) ?></p>
  <?php endif; ?>
  <?php if (!empty($success)): ?>
    <p class="alert alert-success" role="alert"><?= htmlspecialchars($success) ?></p>
  <?php endif; ?>

  <form action="create_user.php" method="post" novalidate>
  <div class="row g-3 mb-3">
    <div class="col-sm-6">
      <label for="first_name" class="form-label">Prénom</label>
      <input type="text" class="form-control form-control-lg" id="first_name" name="firstName" value="<?= htmlspecialchars($firstName) ?>">
    </div>
    <div class="col-sm-6">
      <label for="last_name" class="form-label">Nom</label>
      <input type="text" class="form-control form-control-lg" id="last_name" name="lastName" value="<?= htmlspecialchars($lastName) ?>">
    </div>
  </div>
  <div class="mb-3">
    <label for="email" class="form-label">Adresse email</label>
    <input type="email" class="form-control form-control-lg" id="email" name="email" value="<?= htmlspecialchars($email) ?>">
  </div>
  <div class="mb-3">
    <label for="password" class="form-label">Mot de passe</label>
    <input type="password" class="form-control form-control-lg" id="password" name="password">
  </div>
  <div class="mb-3">
    <label for="password_confirmation" class="form-label">Confirmer le mot de passe</label>
    <input type="password" class="form-control form-control-lg" id="password_confirmation" name="confirm">
  </div>
  <button type="submit" class="btn btn-onzer btn-lg w-100">S'inscrire</button>
</form>

  <p class="text-center onzer-muted mt-4 mb-0">Déjà un compte ? <a href="login.php" class="auth-link">Connectez-vous</a></p>
</section>
<?php require __DIR__ . '/footer.php'; ?>
