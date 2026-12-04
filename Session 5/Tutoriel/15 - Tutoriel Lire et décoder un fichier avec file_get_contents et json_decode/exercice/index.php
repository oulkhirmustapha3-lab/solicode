<?php

function getBooks() {
    $fichier = __DIR__ . '/data/livres.json';

    if (!file_exists($fichier)) {
        return [];
    }

    $contenu = file_get_contents($fichier);
    $livres = json_decode($contenu, true);

    return is_array($livres) ? $livres : [];
}


function countBooks($livres) {
    return count($livres);
}

function availableBooks($livres) {
    $resultat = [];
    foreach ($livres as $livre) {
        if ($livre['disponible']) {
            $resultat[] = $livre;
        }
    }
    return $resultat;
}


function booksWithDateFilter($livres, $annee) {
    $resultat = [];
    foreach ($livres as $livre) {
        if ($livre['annee_publication'] >= $annee) {
            $resultat[] = $livre;
        }
    }
    return $resultat;
}


function booksWithCategoryFilter($livres, $categorie) {
    $nombre = 0;
    foreach ($livres as $livre) {
        if ($livre['categorie'] === $categorie) {
            $nombre++;
        }
    }
    return $nombre;
}


$livres = getBooks();

$nb_total = countBooks($livres);
$nb_disponibles = countBooks(availableBooks($livres));

$livres_affiches = booksWithDateFilter($livres, 2011);


$stats_categories = [];
foreach (array_unique(array_column($livres, 'categorie')) as $categorie) {
    $stats_categories[$categorie] = booksWithCategoryFilter($livres, $categorie);
}

require 'index-template.php';