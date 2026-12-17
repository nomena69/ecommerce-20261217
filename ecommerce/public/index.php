<?php
// public/index.php
require __DIR__ . '/../vendor/autoload.php';
Flight::set('flight.views.path', __DIR__ . '/../app/views');

Flight::register('db', 'PDO', ['sqlite:' . __DIR__ . '/../data/shop.db'], function ($pdo) {
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
});

function page($vue, $donnees = []) {
    $titre      = $donnees['titre'] ?? 'Atelier éditorial';
    $pageActive = $donnees['pageActive'] ?? '';

    $header  = Flight::view()->render('partials/header', ['pageActive' => $pageActive], true);
    $contenu = Flight::view()->render($vue, $donnees, true);
    $footer  = Flight::view()->render('partials/footer', [], true);

    Flight::render('layout', [
        'titre'   => $titre,
        'header'  => $header,
        'contenu' => $contenu,
        'footer'  => $footer
    ]);
}

Flight::route('GET /', function () {
    page('home', ['titre' => 'Atelier éditorial', 'pageActive' => 'accueil']);
});

Flight::route('GET /products', function () {
    page('products', ['titre' => 'Produits', 'pageActive' => 'produits']);
});

Flight::route('GET /product', function () {
    page('single-product', ['titre' => 'Air Force 1 X', 'pageActive' => 'produits']);
});

Flight::start();