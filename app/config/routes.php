<?php
Flight::render('partials/header', ['categories' => $cats], 'header'); 
Flight::render('partials/footer', [], 'footer'); 
Flight::render('home', [], 'contenu'); 
Flight::render('layout', ['titre' => 'Accueil']); 

<?php

function page(string $vue, array $donnees = [], string $titre = 'Accueil'): void
{
    $cats = []; // récupère ici les catégories pour le header si besoin

    Flight::render('partials/header', ['categories' => $cats], 'header');
    Flight::render('partials/footer', [], 'footer');
    Flight::render($vue, $donnees, 'contenu');
    Flight::render('layout', ['titre' => $titre]);
}

Flight::route('GET /', function () {
    page('home', [], 'Accueil');
});