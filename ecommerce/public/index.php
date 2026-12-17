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

    Flight::render('partials/header', ['pageActive' => $pageActive], 'header');
    Flight::render('partials/footer', [], 'footer');
    Flight::render($vue, $donnees, 'contenu');
    Flight::render('layout', ['titre' => $titre]);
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