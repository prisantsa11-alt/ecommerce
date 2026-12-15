<?php

require_once __DIR__ . '/../models/categorie.php';
function page(string $vue, array $donnees = [], string $titre = 'Hexashop'): void
{
    $cats = liste_categories(Flight::db());

    Flight::render('partials/header', ['categories' => $cats, 'titre' => $titre], 'header');
    Flight::render('partials/footer', ['categories' => $cats], 'footer');
    Flight::render($vue, $donnees, 'contenu');
    Flight::render('layout', ['titre' => $titre]);
}

Flight::route('GET /', function () {
    page('home', [], 'Accueil');
});