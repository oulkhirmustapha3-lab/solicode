<?php
function offres_emploi(){
    $fichier = __DIR__. "/data/offres.json";
    if (!file_exists($fichier)){
        return[];
    }
    $contenu_json = file_get_contents($fichier);
    $offresJson = json_decode($contenu_json , true);
    return is_array($offresJson) ? $offresJson : [];
}
$offres = offres_emploi();
require("offres-template.php");