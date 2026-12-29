<?php
require_once 'db.php';
$sql = "
    SELECT * , categorie.libelle
    FROM article 
    JOIN categorie  ON article.categorie_id = categorie.id
    where libelle = 'UI / UX'
    LIMIT 6
";
$sql2 ="
SELECT *
    FROM article 
    JOIN categorie  ON article.categorie_id = categorie.id
    where date_creation >2022
";

$stmt = $pdo -> query($sql);
$article = $stmt -> fetchall();

$stmt2 = $pdo -> query($sql2);
$article2 = $stmt2 -> fetchall();

$stmtCAtegories = $pdo ->query("select * from categorie order by libelle asc");
$categorie = $stmtCAtegories -> fetchall();

require 'index-template.php';
?>