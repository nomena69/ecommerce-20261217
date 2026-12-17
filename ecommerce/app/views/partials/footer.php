<footer id="contact" class="site-footer">
  <div class="container footer-grid">
    <div class="footer-brand">
      <span class="footer-logo">Hexashop</span>
      <p class="footer-text">16501 Collins Ave, Sunny Isles Beach, FL 33160, United States</p>
      <p class="footer-text">hexashop@company.com<br>010-020-0340</p>
    </div>
    <div class="footer-col">
      <b>Boutique</b>
      <?php foreach ($categories as $cat): ?>
        <a href="/categorie/<?= $cat['id'] ?>"><?= $cat['nom'] ?></a>
      <?php endforeach; ?>
    </div>
    <div class="footer-col">
      <b>Liens utiles</b>
      <a href="/">Accueil</a>
      <a href="#">À propos</a>
      <a href="#">Aide</a>
      <a href="#contact">Contact</a>
    </div>
    <div class="footer-col">
      <b>Horaires</b>
      <span>Tous les jours<br>07:30 - 21:30</span>
      <span>North Miami Beach</span>
    </div>
  </div>
  <div class="container footer-bottom">
    Copyright © 2022 HexaShop Co., Ltd. Tous droits réservés. Design d'origine : TemplateMo.
  </div>
</footer>
