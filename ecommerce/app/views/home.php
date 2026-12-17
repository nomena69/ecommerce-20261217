<section class="container hero">
    <div class="hero-content">
      <span class="eyebrow">Boutique en ligne · Mode femme, homme, enfant</span>
      <h1 class="hero-title">Les détails font <em>toute la différence.</em></h1>
      <p class="hero-text">Des pièces choisies une à une, des coupes simples et des matières qui durent. Bienvenue chez Hexashop.</p>
      <div class="hero-actions">
        <a href="/products" class="btn btn-primary">Découvrir la collection</a>
        <a href="#nouveautes" class="link-underline">Voir les nouveautés</a>
      </div>
    </div>
    <div class="hero-media">
      <img src="/assets/images/left-banner-image.jpg" alt="Femme en robe bordeaux avec des sacs de shopping" class="hero-img-main">
      <img src="/assets/images/baner-right-image-01.jpg" alt="Femme avec lunettes et sac" class="hero-img-circle">
      <img src="/assets/images/explore-image-01.jpg" alt="Sac matelassé et accessoires" class="hero-img-small">
      <div class="hero-badge">Nouvelle collection</div>
    </div>
  </section>

  <div class="marquee-band">
    <div class="container marquee-content">
      <?php foreach ($categories as$cat): ?>
        <span><?= htmlspecialchars($cat['nom']) ?></span>
      <?php endforeach; ?>
    </div>
  </div>

  <section class="container categories-section">
    <div class="section-header">
      <h2 class="section-title">Quatre façons<br>de s'habiller.</h2>
      <p class="section-desc">Chaque univers a sa collection, ses coupes et ses nouveautés de la saison.</p>
    </div>
    <div class="categories-grid">
      <?php $n = 1; foreach ($categories as$cat): ?>
        <a href="/categorie/<?= $cat['id'] ?>" class="category-card">
          <img src="/assets/images/<?= $cat['image'] ?>" alt="<?= $cat['nom'] ?>" class="category-img">
          <span class="category-meta">
            <span class="category-name"><?= $cat['nom'] ?></span>
            <span class="category-num">0<?= $n++ ?></span>
          </span>
        </a>
      <?php endforeach; ?>
    </div>
  </section>

  <?php
    $nouveautesMap = is_array($nouveautesParCategorie ?? null) ? $nouveautesParCategorie : [];
    $produitsFemmes  =$nouveautesMap[1] ?? [];
    $produitsHommes  =$nouveautesMap[2] ?? [];
    $produitsEnfants =$nouveautesMap[3] ?? [];
  ?>

  <section id="nouveautes" class="container new-arrivals">
    <h2 class="section-title section-title-mb">Les nouveautés</h2>

    <div id="femmes" class="arrival-row">
      <div class="arrival-intro">
        <h3 class="arrival-title">Femmes</h3>
        <p class="arrival-desc">Des détails soignés, du jour au soir.</p>
        <a href="/categorie/1" class="link-underline link-underline-sm">Tout voir</a>
      </div>
      <?php $nbF = min(3, count($produitsFemmes)); ?>
      <?php for ($i = 0; $i < $nbF; $i++): ?>
        <?php
          $p = $produitsFemmes[$i];
          $photo = (string) ($p['photo'] ?? '');
          if ($photo !== '' &&$photo[0] !== '/') {
              $photo = '/' .$photo;
          }
        ?>
        <a href="/product/<?= (int) $p['id'] ?>" class="product-card">
          <img src="<?= htmlspecialchars($photo) ?>" alt="<?= htmlspecialchars($p['nom']) ?>" class="product-img">
          <span class="product-meta">
            <span class="product-name"><?= htmlspecialchars($p['nom']) ?></span>
            <span class="product-price">$<?= number_format((float)$p['prix'], 2) ?></span>
          </span>
        </a>
      <?php endfor; ?>
    </div>

    <div id="hommes" class="arrival-row">
      <div class="arrival-intro">
        <h3 class="arrival-title">Hommes</h3>
        <p class="arrival-desc">Des basiques solides et quelques audaces.</p>
        <a href="/categorie/2" class="link-underline link-underline-sm">Tout voir</a>
      </div>
      <?php $nbH = min(3, count($produitsHommes)); ?>
      <?php for ($i = 0; $i < $nbH; $i++): ?>
        <?php
          $p = $produitsHommes[$i];
          $photo = (string) ($p['photo'] ?? '');
          if ($photo !== '' &&$photo[0] !== '/') {
              $photo = '/' .$photo;
          }
        ?>
        <a href="/product/<?= (int) $p['id'] ?>" class="product-card">
          <img src="<?= htmlspecialchars($photo) ?>" alt="<?= htmlspecialchars($p['nom']) ?>" class="product-img">
          <span class="product-meta">
            <span class="product-name"><?= htmlspecialchars($p['nom']) ?></span>
            <span class="product-price">$<?= number_format((float)$p['prix'], 2) ?></span>
          </span>
        </a>
      <?php endfor; ?>
    </div>

    <div id="enfants" class="arrival-row arrival-row-last">
      <div class="arrival-intro">
        <h3 class="arrival-title">Enfants</h3>