<?php require __DIR__ . '/header.php'; ?>

<section class="home-hero">
  <a href="index.php" class="onzer-logo auth-brand"><span>ϑ</span> Onzer</a>
  <div class="home-hero-content">
    <div class="auth-kicker">Toute ta musique. Un seul endroit.</div>
    <h1>Ton catalogue mérite mieux qu’une simple liste.</h1>
    <p>Onzer rassemble tes artistes, tes albums et tes morceaux dans une expérience musicale claire, rapide et faite pour toi.</p>
    <a href="login.php" class="btn btn-onzer btn-lg home-cta">
      S’identifier <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
    </a>
  </div>
  <div class="home-highlights" aria-label="Les avantages Onzer">
    <span><i class="fa-solid fa-compact-disc" aria-hidden="true"></i> Explore ta collection</span>
    <span><i class="fa-solid fa-headphones" aria-hidden="true"></i> Lance tes morceaux</span>
    <span><i class="fa-solid fa-bolt" aria-hidden="true"></i> Enrichis ta bibliothèque</span>
  </div>
</section>

<section class="pricing-section" aria-labelledby="pricing-title">
  <div class="pricing-heading">
    <div class="auth-kicker">Des offres sans fausse note</div>
    <h2 id="pricing-title">Choisis ton rythme.</h2>
    <p>Commence gratuitement, puis passe à la vitesse supérieure quand ta collection grandit.</p>
  </div>
  <div class="pricing-grid">
    <article class="pricing-card">
      <div class="pricing-plan">Découverte</div>
      <div class="pricing-price"><strong>0 €</strong><span>/ mois</span></div>
      <p>Pour commencer ta collection et découvrir Onzer.</p>
      <ul>
        <li><i class="fa-solid fa-check" aria-hidden="true"></i> Jusqu’à 25 albums</li>
        <li><i class="fa-solid fa-check" aria-hidden="true"></i> Lecteur musical</li>
        <li><i class="fa-solid fa-check" aria-hidden="true"></i> Catalogue personnel</li>
      </ul>
    </article>
    <article class="pricing-card featured">
      <span class="pricing-badge">Le plus populaire</span>
      <div class="pricing-plan">Pulse</div>
      <div class="pricing-price"><strong>4,99 €</strong><span>/ mois</span></div>
      <p>Pour les passionnés qui veulent tout centraliser.</p>
      <ul>
        <li><i class="fa-solid fa-check" aria-hidden="true"></i> Albums illimités</li>
        <li><i class="fa-solid fa-check" aria-hidden="true"></i> Pochettes personnalisées</li>
        <li><i class="fa-solid fa-check" aria-hidden="true"></i> Artistes illimités</li>
      </ul>
    </article>
    <article class="pricing-card">
      <div class="pricing-plan">Studio</div>
      <div class="pricing-price"><strong>9,99 €</strong><span>/ mois</span></div>
      <p>Pour partager et administrer un vaste catalogue.</p>
      <ul>
        <li><i class="fa-solid fa-check" aria-hidden="true"></i> Tout dans Pulse</li>
        <li><i class="fa-solid fa-check" aria-hidden="true"></i> Plusieurs administrateurs</li>
        <li><i class="fa-solid fa-check" aria-hidden="true"></i> Accès prioritaire</li>
      </ul>
    </article>
  </div>
  <div class="pricing-action">
    <a href="create_user.php" class="btn btn-onzer btn-lg home-cta">Commencer avec Onzer <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
  </div>
</section>

<?php require __DIR__ . '/footer.php'; ?>