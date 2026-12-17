<section class="container single-product-section">
    <div class="breadcrumb breadcrumb-lg">
      <a href="/">Accueil</a> &nbsp;/&nbsp; <a href="/products">Produits</a> &nbsp;/&nbsp; <span class="breadcrumb-current">Air Force 1 X</span>
    </div>

    <div class="single-product-layout">
      <div class="product-gallery">
        <img src="/assets/images/single-product-01.jpg" alt="Basket blanche à talon noir, vue de profil" class="product-gallery-main">
        <div class="product-gallery-thumbs">
          <img src="/assets/images/single-product-02.jpg" alt="Basket portée avec un pantalon beige" class="product-gallery-thumb">
          <img src="/assets/images/men-02.jpg" alt="Homme en veste en jean et baskets blanches" class="product-gallery-thumb">
        </div>
      </div>

      <div class="product-info">
        <span class="eyebrow">Hommes</span>
        <h1 class="single-product-title">Air Force <em>1 X</em></h1>
        <span class="single-product-price">$90.00</span>
        <p class="single-product-desc">Une basket basse blanche, un contrepoint noir au talon et à la semelle. Simple à porter, facile à associer.</p>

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
            <b id="total" class="total-value">$90.00</b>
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
      <a href="/product" class="product-card product-card-lg">
        <img src="/assets/images/men-01.jpg" alt="Classic Spring" class="product-img">
        <span class="product-meta"><span class="product-name product-name-md">Classic Spring</span><span class="product-price">$120.00</span></span>
      </a>
      <a href="/product" class="product-card product-card-lg">
        <img src="/assets/images/men-03.jpg" alt="Love Nana '20" class="product-img">
        <span class="product-meta"><span class="product-name product-name-md">Love Nana ‘20</span><span class="product-price">$150.00</span></span>
      </a>
      <a href="/product" class="product-card product-card-lg">
        <img src="/assets/images/women-01.jpg" alt="New Green Jacket" class="product-img">
        <span class="product-meta"><span class="product-name product-name-md">New Green Jacket</span><span class="product-price">$75.00</span></span>
      </a>
    </div>
  </section>

  <script>
    (function(){
      var q = 1, price = 90;
      var qty = document.getElementById('qty'), total = document.getElementById('total');
      function maj() { qty.textContent = q; total.textContent = '$' + (price * q).toFixed(2); }
      document.getElementById('dec').addEventListener('click', function() { q = Math.max(1, q - 1); maj(); });
      document.getElementById('inc').addEventListener('click', function() { q = Math.min(99, q + 1); maj(); });
    })();
  </script>