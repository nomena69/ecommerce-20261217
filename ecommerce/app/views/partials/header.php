<div class="announcement-bar">Livraison offerte dès 100 $ · Nouvelle collection de printemps</div>

<header class="site-header">
  <a href="/" class="site-logo">Hexashop</a>
  <nav class="site-nav">
    <a href="/">Accueil</a>
    <?php foreach ($categories as $cat): ?>
      <a href="/categorie/<?= htmlspecialchars($cat['id']) ?>">
        <?= htmlspecialchars($cat['nom']) ?>
      </a>
    <?php endforeach; ?>
    <a href="/products"<?= $pageActive === 'produits' ? ' class="active"' : '' ?>>Produits</a>
    <a href="#">À propos</a>
    <a href="#contact">Contact</a>
  </nav>
  <a href="#" class="btn btn-outline">Panier (0)</a>
</header>
