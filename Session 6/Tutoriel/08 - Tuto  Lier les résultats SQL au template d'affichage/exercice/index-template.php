<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>1-les articles appartement ' UI / UX'</h1>
    <?php foreach($article as $art): ?>
        <p> id: <?= $art['id'] ?> ,titre : <?= $art['titre'] ?> ,categorie : <?= $art['libelle'] ?> </p>
    <?php endforeach; ?>  
    
    <h1>2-les articles créer à partir de 2022</h1>
    <?php foreach($article2 as $art2): ?>
        <p> id: <?= $art2['id'] ?> ,titre : <?= $art2['titre'] ?> ,date creation : <?= $art2['date_creation'] ?> </p>
    <?php endforeach; ?> 
</body>
</html>