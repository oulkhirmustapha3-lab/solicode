<?php
function get_articles(){
    $fichier= __DIR__.'/data/articles.json';
    if ( !file_exists($fichier)){
        return [];
    }
    $contenu_json = file_get_contents($fichier);
    $articles = json_decode($contenu_json, true);
    return is_array($articles)? $articles : [];
}
$projects = get_articles();

require ('index-template.php');
