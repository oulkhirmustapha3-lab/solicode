<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bibliothéque</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        *{
            margin: 15px;
        }
        .cards{
            display: flex;
            justify-content: space-between; 
            flex-wrap:wrap ;
            /* flex :1; */
        }
        .card{
            /* display: flex;
            justify-content: space-between; */
            border: 1px solid blue;
            border-radius: 15px;
            padding: 15px;
            width: 40%;
            background-color: bisque;
            
        }
        .dispo{
            display: flex;
            justify-content: space-between;
        }
        .disponible{
            color:blue;
        }
        .nonDisponible{
            color :red;
        }
        .informatique{
            color: blue;
        }
        .roman{
            color:red;
        }
        .science{
            color: gray;
        }
    </style>

</head>
<body>
    <h1>Bibliothéque</h1>
    <section class="cards">
        <?php foreach($articles as $article): ?>
        <article class="card">
            <div class="dispo">
                <h3><?= $article['titre'] ?></h3>
                <i class="fa-solid fa-star <?php if($article['disponible']==1){
                    echo "disponible";
                }else{
                    echo "nonDisponible";
                } ?>"></i>
            </div>
            <p>Description :<span> <?= $article['description'] ?> </span></p>
            <div class="dispo aut">
                <p>Annee de publication :<span> <?= $article['annee_publication'] ?> </span></p>
                <p> Auteur :<span> <?= $article['auteur'] ?> </span></p>
            </div>
            <div class="dispo cat"> 
                <p>Prix :<span> <?= $article['prix'] ?></span></p>
                <p>Categorie :<span class ="<?php if ($article['nom']=='Science'){
                    echo 'science';
                }elseif ($article['nom']=='Roman'){
                    echo 'roman';
                }else {
                    echo 'informatique';
                } ?>"> <?= $article['nom'] ?></span></p>
            </div>
            
        </article>
        <?php endforeach; ?>
    </section>
</body>
</html>