<?php
require_once 'db.php';
$sql = "
    SELECT a.*, c.libelle AS categorie_libelle, c.couleur AS categorie_couleur
    FROM article a
    JOIN categorie c ON a.categorie_id = c.id
    ORDER BY a.date_creation DESC
    LIMIT 6
";

$stmt = $pdo -> query($sql);
$article = $stmt -> fetchall();

$stmtCAtegories = $pdo ->query("select * from categorie order by libelle asc");
$categorie = $stmtCAtegories -> fetchall();
require 'index-template.php';
?>