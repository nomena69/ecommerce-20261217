<section class="container page-header">
    <div class="breadcrumb">
      <a href="/">Accueil</a> &nbsp;/&nbsp; <span class="breadcrumb-current">Produits</span>
    </div>
    <div class="page-header-row">
      <h1 class="page-title">Tous nos <em>produits.</em></h1>
      <p class="page-subtitle">Découvrez l'ensemble de nos pièces pour femmes, hommes et enfants.</p>
    </div>
    <div class="filter-bar">
      <a href="/products"<?= ($categorieActiveId ?? null) === null ? ' class="active"' : '' ?>>Tout</a>
      <a href="/categorie/1"<?= ($categorieActiveId ?? null) === 1 ? ' class="active"' : '' ?>>Femmes</a>
      <a href="/categorie/2"<?= ($categorieActiveId ?? null) === 2 ? ' class="active"' : '' ?>>Hommes</a>
      <a href="/categorie/3"<?= ($categorieActiveId ?? null) === 3 ? ' class="active"' : '' ?>>Enfants</a>
      <a href="/categorie/4"<?= ($categorieActiveId ?? null) === 4 ? ' class="active"' : '' ?>>Accessoires</a>
    </div>
  </section>

  <section class="container products-section">
    <div class="products-grid">
      <?php $listeProduits = is_array($produits ?? null) ? $produits : []; ?>
      <?php $nbProduits = count($listeProduits); ?>
      <?php for ($i = 0; $i < $nbProduits; $i++): ?>
        <?php $p = $listeProduits[$i]; ?>
        <?php
          $photo = (string) ($p['photo'] ?? '');
          if ($photo !== '' && $photo[0] !== '/') {
              $photo = '/' . $photo;
          }
          $offsetClass = ($i % 3 === 1) ? ' product-card-offset' : '';
        ?>
        <a href="/product?id=<?= (int) $p['id'] ?>" class="product-card product-card-lg<?= $offsetClass ?>">
          <img src="<?= htmlspecialchars($photo) ?>" alt="<?= htmlspecialchars($p['nom']) ?>" class="product-img">
          <span class="product-meta">
            <span class="product-name product-name-lg"><?= htmlspecialchars($p['nom']) ?></span>
            <span class="product-price">$<?= number_format((float) $p['prix'], 2) ?></span>
          </span>
        </a>
      <?php endfor; ?>
    </div>

    <nav aria-label="Pagination" class="pagination">
      <a href="#" class="active">1</a>
      <a href="#">2</a>
      <a href="#">3</a>
      <a href="#">4</a>
      <a href="#" aria-label="Page suivante">→</a>
    </nav>
  </section>