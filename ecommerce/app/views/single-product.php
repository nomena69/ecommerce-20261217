<?php
  $photo = (string) ($produit['photo'] ?? '');
  if ($photo !== '' && $photo[0] !== '/') {
      $photo = '/' . $photo;
  }
  $prix = (float) ($produit['prix'] ?? 0);
?>

<section class="container single-product-section">
    <div class="breadcrumb breadcrumb-lg">
      <a href="/">Accueil</a> &nbsp;/&nbsp; <a href="/products">Produits</a> &nbsp;/&nbsp; <span class="breadcrumb-current"><?= htmlspecialchars($produit['nom']) ?></span>
    </div>

    <div class="single-product-layout">
      <div class="product-gallery">
        <img src="<?= htmlspecialchars($photo) ?>" alt="<?= htmlspecialchars($produit['nom']) ?>" class="product-gallery-main">
        <div class="product-gallery-thumbs">
          <img src="<?= htmlspecialchars($photo) ?>" alt="<?= htmlspecialchars($produit['nom']) ?>" class="product-gallery-thumb">
          <img src="<?= htmlspecialchars($photo) ?>" alt="<?= htmlspecialchars($produit['nom']) ?>" class="product-gallery-thumb">
        </div>
      </div>

      <div class="product-info">
        <span class="eyebrow"><?= htmlspecialchars($produit['categorie_nom'] ?? '') ?></span>
        <h1 class="single-product-title"><?= htmlspecialchars($produit['nom']) ?></h1>
        <span class="single-product-price">$<?= number_format($prix, 2) ?></span>
        <p class="single-product-desc"><?= htmlspecialchars($produit['description'] ?? '') ?></p>

        <div class="purchase-box">
          <div class="qty-row">
            <span class="qty-label">Quantité</span>
            <div class="qty-controls">
              <button type="button" id="dec" aria-label="Diminuer la quantité" class="qty-btn">−</button>
              <span id="qty" class="qty-value">1</span>
              <button type="button" id="inc" aria-label="Augmenter la quantité" class="qty-btn">+</button>
            </div>
          </div>
          <div class="total-row">
            <span>Total</span>
            <b id="total" class="total-value">$<?= number_format($prix, 2) ?></b>
          </div>
          <button type="button" class="btn btn-primary btn-full">Ajouter au panier</button>
        </div>
      </div>
    </div>
  </section>

  <section class="container related-section">
    <div class="section-header section-header-bordered">
      <h2 class="section-title section-title-sm">Vous aimerez <em>aussi.</em></h2>
      <a href="/products" class="link-underline link-underline-sm">Tous les produits</a>
    </div>
    <div class="related-grid">
      <?php foreach (($produitsSimilaires ?? []) as $sim): ?>
        <?php
          $simPhoto = (string) ($sim['photo'] ?? '');
          if ($simPhoto !== '' && $simPhoto[0] !== '/') {
              $simPhoto = '/' . $simPhoto;
          }
        ?>
        <a href="/product/<?= (int) $sim['id'] ?>" class="product-card product-card-lg">
          <img src="<?= htmlspecialchars($simPhoto) ?>" alt="<?= htmlspecialchars($sim['nom']) ?>" class="product-img">
          <span class="product-meta">
            <span class="product-name product-name-md"><?= htmlspecialchars($sim['nom']) ?></span>
            <span class="product-price">$<?= number_format((float) $sim['prix'], 2) ?></span>
          </span>
        </a>
      <?php endforeach; ?>
    </div>
  </section>

  <script>
    (function(){
      var q = 1, price = <?= json_encode($prix) ?>;
      var qty = document.getElementById('qty'), total = document.getElementById('total');
      function maj() { qty.textContent = q; total.textContent = '$' + (price * q).toFixed(2); }
      document.getElementById('dec').addEventListener('click', function() { q = Math.max(1, q - 1); maj(); });
      document.getElementById('inc').addEventListener('click', function() { q = Math.min(99, q + 1); maj(); });
    })();
  </script>
