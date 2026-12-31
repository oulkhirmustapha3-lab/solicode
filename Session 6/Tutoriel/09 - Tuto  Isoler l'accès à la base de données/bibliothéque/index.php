<?php
require_once'db.php';
$sql ="select * from livres 
inner join categories on
categories.id = livres.categorie_id;";

$stmt = $pdo->query($sql);
$articles = $stmt->fetchall();
// print_r($articles);
require'index-template.php'


?>
