<?php
// public/index.php
require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../app/models/categorie.php';
require __DIR__ . '/../app/models/produit.php';


Flight::set('flight.views.path', __DIR__ . '/../app/views');


Flight::register('db', 'PDO', ['sqlite:' . __DIR__ . '/../data/shop.db'], function ($pdo) {
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
});


function page($vue, $donnees = []) {
    $titre      = $donnees['titre'] ?? 'Atelier éditorial';
    $pageActive = $donnees['pageActive'] ?? '';
    $categories = (new categorie())->liste_categorie();

    Flight::render('partials/header', ['pageActive' => $pageActive, 'categories' => $categories], 'header');
    Flight::render('partials/footer', ['categories' => $categories], 'footer');
    Flight::render($vue, $donnees, 'contenu');
    Flight::render('layout', ['titre' => $titre]);
}

Flight::route('GET /', function () {
    $categories = (new categorie())->liste_categorie();
    $nouveautesParCategorie = [];

    $nbCategories = count($categories);
    for ($i = 0; $i < $nbCategories; $i++) {
        $catId = (int) $categories[$i]['id'];
        $nouveautesParCategorie[$catId] = produit::derniers_produits($catId, 3);
    }

    page('home', [
        'titre'                  => 'Atelier éditorial',
        'pageActive'             => 'accueil',
        'nouveautesParCategorie' => $nouveautesParCategorie
    ]);
});

Flight::route('GET /products', function () {
    $produits = produit::tous_les_produits();
    page('products', [
        'titre'             => 'Tous nos produits',
        'pageActive'        => 'produits',
        'produits'          => $produits,
        'categorieActiveId' => null
    ]);
});

Flight::route('GET /categorie/@id', function ($id) {
    $idCategorie = (int) $id;
    $produits = produit::produits_par_categorie($idCategorie);
    page('products', [
        'titre'             => 'Catégorie #' . $idCategorie,
        'pageActive'        => 'produits',
        'produits'          => $produits,
        'categorieActiveId' => $idCategorie
    ]);
});


Flight::route('GET /product/@id', function ($id) {
    $idProduit = (int) $id;
    $produit = produit::fiche_produit($idProduit);

    if (!$produit) {
        Flight::halt(404, 'Produit non trouvé');
    }

    $produitsSimilaires = produit::produits_similaires($idProduit, $produit['categorie_id'], 3);

    page('single-product', [
        'titre'             => $produit['nom'],
        'pageActive'        => 'produits',
        'produit'           => $produit,
        'produitsSimilaires'=> $produitsSimilaires
    ]);
});

Flight::start();